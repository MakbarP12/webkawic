<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\WebConfig;
use App\Services\AutomatedDeliveryService;
use App\Services\CashifyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CashifyWebhookController extends Controller
{
    protected $cashifyService;

    public function __construct(CashifyService $cashifyService)
    {
        $this->cashifyService = $cashifyService;
    }

    public function handle(Request $request): JsonResponse
    {
        $expectedSecret = config('services.cashify.api_secret', '');
        $receivedSecret = $request->input('secret') ?? $request->input('webhook_secret') ?? null;

        if (!empty($expectedSecret) && (empty($receivedSecret) || $receivedSecret !== $expectedSecret)) {
            return response()->json(['status' => 'unauthorized'], 401);
        }

        if (!WebConfig::isEnabled('cashify_enabled')) {
            return response()->json(['status' => 'disabled'], 403);
        }

        return $this->processPaid($request->all());
    }

    public function checkTransactionStatus(Request $request, $transactionId): JsonResponse
    {
        $transaction = Transaction::findOrFail($transactionId);

        $user = Auth::user();
        if (!$user || ($transaction->user_id !== $user->id && $user->role !== 'admin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($transaction->status === 'paid') {
            return response()->json(['status' => 'paid']);
        }

        if ($transaction->status !== 'pending') {
            return response()->json(['status' => $transaction->status]);
        }

        $cashifyTrxId = $transaction->metadata['transactionId'] ?? null;
        if (!$cashifyTrxId) {
            return response()->json(['error' => 'transactionId tidak ada di metadata'], 404);
        }

        $result = $this->cashifyService->checkStatus($cashifyTrxId);

        if (!$result || !isset($result['data'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal cek status ke Cashify',
                'debug_result' => $result,
            ]);
        }

        $cashifyData = $result['data'];
        $cashifyStatus = $cashifyData['status'] ?? 'unknown';

        if ($cashifyStatus === 'paid' || $cashifyStatus === 'success') {
            $transaction->update([
                'status' => 'paid',
                'paid_at' => now(),
                'confirmed_at' => now(),
                'confirmed_by' => 'cashify_polling',
                'amount_received' => $cashifyData['amount'] ?? ($transaction->metadata['total_amount'] ?? $transaction->amount),
                'metadata' => array_merge($transaction->metadata ?? [], [
                    'cashify_poll_response' => $cashifyData,
                    'paid_at' => now()->toDateTimeString(),
                ]),
            ]);

            try {
                app(AutomatedDeliveryService::class)->processDelivery($transaction);
            } catch (\Exception $e) {
                Log::error('Polling delivery failed', ['error' => $e->getMessage()]);
            }

            return response()->json([
                'status' => 'paid',
                'message' => 'Pembayaran berhasil!',
                'redirect' => route('transaction.show', $transaction->id),
            ]);
        }

        return response()->json([
            'status' => $cashifyStatus,
            'message' => 'Status Cashify: ' . strtoupper($cashifyStatus),
        ]);
    }

    public function manualConfirm(Request $request, $transactionId): RedirectResponse
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $transaction = Transaction::findOrFail($transactionId);
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Sudah ' . $transaction->status);
        }

        $transaction->update([
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_at' => now(),
            'confirmed_by' => 'manual_admin_' . $user->id,
            'amount_received' => $transaction->metadata['total_amount'] ?? $transaction->amount,
        ]);

        try {
            app(AutomatedDeliveryService::class)->processDelivery($transaction);
            return back()->with('success', 'Pembayaran dikonfirmasi!');
        } catch (\Exception $e) {
            return back()->with('warning', 'Delivery gagal: ' . $e->getMessage());
        }
    }

    private function processPaid(array $data): JsonResponse
    {
        $amount = (float) ($data['amount'] ?? 0);
        $cashifyTrxId = $data['transactionId'] ?? $data['id'] ?? null;

        $transaction = null;

        // Cari berdasarkan transactionId di metadata (JSON object, bukan array)
        if (!empty($cashifyTrxId)) {
            $transaction = Transaction::where('status', 'pending')
                ->where('metadata->transactionId', $cashifyTrxId)
                ->first();
        }

        // Fallback: cari berdasarkan payment method + amount matching
        if (!$transaction) {
            $transaction = Transaction::where('status', 'pending')
                ->where(function ($q) {
                    $q->whereIn('payment_method', ['qris_cashify', 'QRIS'])
                      ->orWhere('metadata->payment_mode', 'cashify_qris');
                })
                ->where('created_at', '>=', now()->subHours(24))
                ->get()
                ->first(function ($trx) use ($amount) {
                    $expected = $trx->metadata['total_amount'] ?? $trx->amount;
                    return abs((float)$expected - $amount) <= 2;
                });
        }

        if (!$transaction) {
            return response()->json(['status' => 'no_match']);
        }

        $transaction->update([
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_at' => now(),
            'confirmed_by' => 'cashify_webhook',
            'amount_received' => $amount,
            'metadata' => array_merge($transaction->metadata ?? [], [
                'webhook_data' => $data,
                'paid_at' => now()->toDateTimeString(),
            ]),
        ]);

        try {
            app(AutomatedDeliveryService::class)->processDelivery($transaction);
        } catch (\Exception $e) {
            Log::error('Auto delivery failed', ['error' => $e->getMessage()]);
        }

        return response()->json(['status' => 'success']);
    }
}