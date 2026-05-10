<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\TripayService;
use App\Services\AutomatedDeliveryService;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private TripayService $tripayService,
        private AutomatedDeliveryService $deliveryService,
        private WhatsappService $whatsappService
    ) {}

    /**
     * Handle Tripay webhook callback
     */
    public function handle(Request $request)
    {
        // Get callback signature from header
        $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
        
        // Get request body as JSON
        $json = $request->all();

        // Validate signature
        if (!$this->tripayService->validateCallbackSignature($callbackSignature, $json)) {
            Log::warning('Invalid Tripay callback signature', [
                'signature' => $callbackSignature,
                'data' => $json
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid signature'
            ], 403);
        }

        // Get transaction by reference
        $reference = $json['reference'] ?? null;
        
        if (!$reference) {
            Log::error('Tripay webhook: No reference provided');
            return response()->json([
                'success' => false,
                'message' => 'No reference provided'
            ], 400);
        }

        $transaction = Transaction::where('tripay_reference', $reference)->first();

        if (!$transaction) {
            Log::error('Tripay webhook: Transaction not found', [
                'reference' => $reference
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        // Get status from callback
        $status = strtolower($json['status'] ?? '');

        Log::info('Tripay webhook received', [
            'reference' => $reference,
            'status' => $status,
            'transaction_id' => $transaction->id
        ]);

        // Process based on status
        switch ($status) {
            case 'paid':
                $this->handlePaidStatus($transaction, $json);
                break;

            case 'expired':
                $this->handleExpiredStatus($transaction, $json);
                break;

            case 'failed':
                $this->handleFailedStatus($transaction, $json);
                break;

            case 'refund':
                $this->handleRefundStatus($transaction, $json);
                break;

            default:
                Log::warning('Tripay webhook: Unknown status', [
                    'status' => $status,
                    'reference' => $reference
                ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Callback processed'
        ]);
    }

    /**
     * Handle paid status
     */
    private function handlePaidStatus(Transaction $transaction, array $data): void
    {
        if ($transaction->isPaid()) {
            Log::info('Transaction already paid', [
                'transaction_id' => $transaction->id
            ]);
            return;
        }

        // Update transaction
        $transaction->update([
            'status' => 'paid',
            'paid_at' => now(),
            'amount_received' => $data['amount_received'] ?? $transaction->amount,
            'metadata' => array_merge($transaction->metadata ?? [], [
                'paid_callback' => $data,
                'paid_at' => now()->toISOString()
            ])
        ]);

        Log::info('Transaction marked as paid', [
            'transaction_id' => $transaction->id,
            'reference' => $transaction->tripay_reference
        ]);

        // Send WhatsApp notification - Payment Success
        try {
            $this->whatsappService->sendPaymentSuccessNotification($transaction);
            $this->whatsappService->notifyAdmin("💰 Pembayaran diterima!\nOrder: #{$transaction->transaction_code}\nProduk: {$transaction->product->title}\nTotal: Rp " . number_format($transaction->amount, 0, ',', '.'));
        } catch (\Exception $e) {
            Log::warning('WhatsApp notification failed on paid', ['error' => $e->getMessage()]);
        }

        // Trigger automated delivery
        $this->deliveryService->processDelivery($transaction);
    }

    /**
     * Handle expired status
     */
    private function handleExpiredStatus(Transaction $transaction, array $data): void
    {
        $transaction->update([
            'status' => 'expired',
            'metadata' => array_merge($transaction->metadata ?? [], [
                'expired_callback' => $data,
                'expired_at_callback' => now()->toISOString()
            ])
        ]);

        Log::info('Transaction expired', [
            'transaction_id' => $transaction->id,
            'reference' => $transaction->tripay_reference
        ]);
    }

    /**
     * Handle failed status
     */
    private function handleFailedStatus(Transaction $transaction, array $data): void
    {
        $transaction->update([
            'status' => 'failed',
            'metadata' => array_merge($transaction->metadata ?? [], [
                'failed_callback' => $data,
                'failed_at' => now()->toISOString()
            ])
        ]);

        Log::info('Transaction failed', [
            'transaction_id' => $transaction->id,
            'reference' => $transaction->tripay_reference
        ]);
    }

    /**
     * Handle refund status
     */
    private function handleRefundStatus(Transaction $transaction, array $data): void
    {
        $transaction->update([
            'status' => 'refunded',
            'metadata' => array_merge($transaction->metadata ?? [], [
                'refund_callback' => $data,
                'refunded_at' => now()->toISOString()
            ])
        ]);

        // If account was already delivered, mark it as available again
        if ($transaction->accountData) {
            $transaction->accountData->update([
                'is_sold' => false,
                'transaction_id' => null
            ]);
        }

        Log::info('Transaction refunded', [
            'transaction_id' => $transaction->id,
            'reference' => $transaction->tripay_reference
        ]);
    }
}