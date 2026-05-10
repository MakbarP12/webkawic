<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Voucher;
use App\Models\WebConfig;
use App\Services\CashifyService;
use App\Services\TripayService;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    protected $tripayService;
    protected $cashifyService;
    protected $whatsappService;

    public function __construct(TripayService $tripayService, CashifyService $cashifyService, WhatsappService $whatsappService)
    {
        $this->tripayService = $tripayService;
        $this->cashifyService = $cashifyService;
        $this->whatsappService = $whatsappService;
    }

    public function show(Product $product)
    {
        if ($product->status !== 'active') {
            abort(404, 'Produk tidak ditemukan');
        }

        $product->load(['images', 'primaryImage', 'category']);

        $paymentMode = WebConfig::getValue('payment_mode', 'tripay_qris');
        $useCashify = $paymentMode === 'qris_static' && WebConfig::isEnabled('cashify_enabled');

        $paymentChannels = [];

        if (!$useCashify) {
            $paymentChannels = $this->tripayService->getPaymentChannels();
        }

        return view('checkout', compact('product', 'paymentChannels', 'useCashify'));
    }

    public function process(Request $request, Product $product)
    {
        $paymentMode = WebConfig::getValue('payment_mode', 'tripay_qris');
        $useCashify = $paymentMode === 'qris_static' && WebConfig::isEnabled('cashify_enabled');

        $rules = [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'voucher_code' => 'nullable|string|max:50',
        ];

        if (!$useCashify) {
            $rules['payment_method'] = 'required|string';
        }

        $request->validate($rules);

        if (!$product->hasAvailableStock()) {
            return back()->with('error', 'Produk sedang tidak tersedia');
        }

        try {
            DB::beginTransaction();

            $voucher = null;
            $discountAmount = 0;
            $voucherCode = null;

            if ($request->filled('voucher_code')) {
                $voucher = Voucher::where('code', strtoupper(trim($request->voucher_code)))->first();
                $user = Auth::user();
                if ($voucher && $voucher->isValid() && $user && $voucher->isUsableByUser($user->id) && $product->price >= $voucher->min_purchase) {
                    $discountAmount = $voucher->calculateDiscount((float) $product->price);
                    $voucherCode = $voucher->code;
                }
            }

            $transactionCode = 'TRX-' . strtoupper(Str::random(10));
            $finalPrice = max(0, (float) $product->price - $discountAmount);

            if ($useCashify) {
                $feeData = $this->cashifyService->calculateFee($finalPrice);
                $paymentMethod = 'qris_cashify';
            } else {
                $paymentChannels = $this->tripayService->getPaymentChannels();

                if (empty($paymentChannels)) {
                    return back()->with('error', 'Metode pembayaran tidak tersedia saat ini. Silakan coba lagi nanti.');
                }

                $paymentMethod = $request->payment_method;

                if (empty($paymentMethod) || !in_array($paymentMethod, array_column($paymentChannels, 'code'), true)) {
                    $paymentMethod = $paymentChannels[0]['code'];
                }

                $feeData = $this->tripayService->calculateFee($paymentMethod, $finalPrice);
            }

            $transaction = Transaction::create([
                'transaction_code' => $transactionCode,
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'amount' => $product->price,
                'status' => 'pending',
                'delivery_status' => 'pending',
                'payment_method' => $paymentMethod,
                'fee_customer' => $feeData['fee'] ?? 0,
                'total_fee' => $feeData['fee'] ?? 0,
                'voucher_code' => $voucherCode,
                'discount_amount' => $discountAmount,
                'unique_code' => 0,
                'expired_at' => now()->addDay(),
                'metadata' => ['payment_mode' => $useCashify ? 'cashify_qris' : 'tripay_qris'],
            ]);

            if ($voucher && $discountAmount > 0) {
                $voucher->use(Auth::id(), $transaction->id, $discountAmount);
            }

            // ============== CASHIFY ==============
            if ($useCashify) {
                $cashifyData = $this->cashifyService->createPayment([
                    'amount' => round($feeData['total']),
                ]);

                if (isset($cashifyData['error'])) {
                    DB::rollBack();
                    return back()->with('error', $cashifyData['error']);
                }

                if (empty($cashifyData['qr_string']) || empty($cashifyData['transactionId'])) {
                    DB::rollBack();
                    Log::error('Cashify Response Invalid', ['data' => $cashifyData]);
                    return back()->with('error', 'Gagal membuat pembayaran QRIS. Response tidak valid.');
                }

                $transaction->update([
                    'tripay_reference' => $cashifyData['transactionId'],
                    'payment_channel'  => 'Cashify QRIS',
                    'payment_url'      => null,
                    'checkout_url'     => null,
                    'expired_at'       => now()->addMinutes($cashifyData['expired_in_minutes'] ?? 15),
                    'metadata'         => array_merge($transaction->metadata ?? [], [
                        'payment_mode'      => 'cashify_qris',
                        'qr_string'         => $cashifyData['qr_string'],
                        'transactionId'     => $cashifyData['transactionId'],
                        'original_amount'   => $cashifyData['originalAmount'],
                        'total_amount'      => $cashifyData['totalAmount'],
                        'unique_nominal'    => $cashifyData['uniqueNominal'],
                        'expired_at'        => now()->addMinutes($cashifyData['expired_in_minutes'] ?? 15)->toDateTimeString(),
                    ]),
                ]);
            }
            // ============== TRIPAY ==============
            else {
                $orderItems = [
                    [
                        'sku' => 'PRD-' . $product->id,
                        'name' => $product->title ?? $product->name,
                        'price' => (int) $finalPrice,
                        'quantity' => 1,
                    ]
                ];

                if (isset($feeData['fee']) && $feeData['fee'] > 0) {
                    $orderItems[] = [
                        'sku' => 'FEE-ADMIN',
                        'name' => 'Biaya Admin',
                        'price' => (int) $feeData['fee'],
                        'quantity' => 1,
                    ];
                }

                $tripayData = $this->tripayService->createTransaction([
                    'method' => $paymentMethod,
                    'merchant_ref' => $transactionCode,
                    'amount' => round($feeData['total']),
                    'customer_name' => $request->customer_name,
                    'customer_email' => $request->customer_email,
                    'customer_phone' => $request->customer_phone ?? '080000000000',
                    'order_items' => $orderItems,
                    'return_url' => route('transaction.show', $transaction->id),
                ]);

                if (!$tripayData || !isset($tripayData['reference'])) {
                    DB::rollBack();
                    Log::error('Tripay Response Error', ['data' => $tripayData]);
                    return back()->with('error', 'Gagal membuat pembayaran ke server. Coba lagi.');
                }

                $transaction->update([
                    'tripay_reference' => $tripayData['reference'],
                    'payment_channel' => $tripayData['payment_name'] ?? $paymentMethod,
                    'payment_url' => $tripayData['payment_url'] ?? null,
                    'checkout_url' => $tripayData['checkout_url'] ?? null,
                    'expired_at' => isset($tripayData['expired_time'])
                        ? \Carbon\Carbon::createFromTimestamp($tripayData['expired_time'])
                        : now()->addDay(),
                    'metadata' => array_merge($transaction->metadata ?? [], $tripayData),
                ]);
            }

            DB::commit();

            try {
                $this->whatsappService->sendTransactionNotification($transaction);
            } catch (\Exception $e) {
                Log::warning('WhatsApp notification failed', ['error' => $e->getMessage()]);
            }

            return redirect()->route('transaction.show', $transaction->id)
                ->with('success', 'Transaksi berhasil. Silakan selesaikan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }
}