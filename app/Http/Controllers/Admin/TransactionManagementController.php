<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\AutomatedDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class TransactionManagementController extends Controller
{
    public function __construct(
        private AutomatedDeliveryService $deliveryService
    ) {}

    public function index(): View
    {
        $transactions = Transaction::with(['user', 'product'])
            ->latest()
            ->paginate(20);

        $pendingConfirmation = Transaction::where('status', 'pending')
            ->where('payment_method', 'QRIS')
            ->whereNotNull('qris_proof')
            ->count();

        return view('pages.admin.transactions.index', compact('transactions', 'pendingConfirmation'));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'product.images', 'accountData', 'messages']);
        return view('pages.admin.transactions.show', compact('transaction'));
    }

    public function manualDeliver(Request $request, Transaction $transaction): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'additional_info' => 'nullable|string',
        ]);

        $success = $this->deliveryService->manualDelivery($transaction, [
            'email' => $request->email,
            'password' => $request->password,
            'additional_info' => $request->additional_info,
        ]);

        if ($success) {
            return redirect()->route('admin.transactions.show', $transaction)
                ->with('success', 'Akun berhasil dikirim ke pembeli!');
        }

        return back()->with('error', 'Gagal mengirim akun. Silakan coba lagi.');
    }

    /**
     * Confirm QRIS payment (admin manual approval)
     */
    public function confirmPayment(Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Transaksi ini sudah tidak bisa dikonfirmasi.');
        }

        // FIX: Auth::user() dan ganti grand_total jadi amount
        $transaction->update([
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_at' => now(),
            'confirmed_by' => Auth::user()->name,
            'amount_received' => $transaction->metadata['total_amount'] ?? $transaction->amount,
        ]);

        // Trigger automated delivery
        try {
            $this->deliveryService->processDelivery($transaction);
        } catch (\Exception $e) {
            Log::warning('Auto delivery failed after confirm', ['error' => $e->getMessage()]);
        }

        return back()->with('success', "Pembayaran untuk {$transaction->transaction_code} berhasil dikonfirmasi!");
    }

    /**
     * Retry automated delivery for paid transactions with pending delivery
     */
    public function retryDelivery(Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'paid') {
            return back()->with('error', 'Hanya transaksi yang sudah dibayar bisa di-retry.');
        }

        if (in_array($transaction->delivery_status, ['auto_delivered', 'completed', 'manual_delivered'])) {
            return back()->with('error', 'Akun sudah terkirim untuk transaksi ini.');
        }

        // Reset delivery status to allow re-processing
        $transaction->update(['delivery_status' => 'pending']);

        try {
            $result = $this->deliveryService->processDelivery($transaction);

            if ($result) {
                $transaction->refresh();
                if (in_array($transaction->delivery_status, ['auto_delivered', 'completed'])) {
                    return back()->with('success', 'Akun berhasil dikirim ulang ke pembeli!');
                } elseif ($transaction->delivery_status === 'manual_processing') {
                    return back()->with('error', 'Tidak ada stok akun tersedia. Silakan kirim manual.');
                }
            }

            return back()->with('error', 'Gagal mengirim ulang. Silakan coba kirim manual.');
        } catch (\Exception $e) {
            Log::error('Retry delivery failed', ['transaction_id' => $transaction->id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Gagal mengirim ulang: ' . $e->getMessage());
        }
    }

    /**
     * Reject QRIS payment
     */
    public function rejectPayment(Request $request, Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Transaksi ini sudah tidak bisa ditolak.');
        }

        // FIX: Auth::user()
        $transaction->update([
            'status' => 'failed',
            'notes' => $request->input('reason', 'Pembayaran ditolak oleh admin'),
            'metadata' => array_merge($transaction->metadata ?? [], [
                'rejected_at' => now()->toDateTimeString(),
                'rejected_by' => Auth::user()->name,
                'rejection_reason' => $request->input('reason'),
            ]),
        ]);

        return back()->with('success', "Transaksi {$transaction->transaction_code} ditolak.");
    }
}