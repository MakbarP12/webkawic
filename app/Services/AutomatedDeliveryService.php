<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\AccountData;
use App\Notifications\AccountDeliveredNotification;
use App\Notifications\ManualDeliveryRequiredNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AutomatedDeliveryService
{
    public function processDelivery(Transaction $transaction): bool
    {
        try {
            DB::beginTransaction();

            // Idempotency check — skip if sudah delivered atau sedang diproses
            $transaction->refresh();
            if (in_array($transaction->delivery_status, ['auto_delivered', 'completed', 'manual_delivered'])) {
                DB::rollBack();
                Log::info('Delivery already processed, skipping', ['transaction_id' => $transaction->id]);
                return true;
            }

            // Cari stok akun yang tersedia (dengan lock agar tidak double-delivery)
            $availableAccount = AccountData::where('product_id', $transaction->product_id)
                ->where('is_sold', false)
                ->whereNull('transaction_id') // belum terikat ke transaksi mana pun
                ->lockForUpdate()
                ->first();

            if ($availableAccount) {
                $this->deliverAutomatically($transaction, $availableAccount);
            } else {
                $this->requireManualDelivery($transaction);
            }

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delivery processing failed', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    
    private function deliverAutomatically(Transaction $transaction, AccountData $accountData): void
    {
        // Tandai akun sebagai terjual & bind ke transaksi ini
        $accountData->update([
            'is_sold' => true,
            'transaction_id' => $transaction->id,
            'delivered_at' => now(),
        ]);

        // Update status transaksi jadi auto_delivered
        $transaction->update([
            'delivery_status' => 'auto_delivered'
        ]);

        // Sinkronkan stok produk dengan jumlah akun yang masih tersedia
        $availableCount = AccountData::where('product_id', $transaction->product_id)
            ->where('is_sold', false)
            ->whereNull('transaction_id')
            ->count();

        $transaction->product->update([
            'stock' => $availableCount
        ]);

        // Notifikasi ke user (opsional, non-blocking)
        try {
            $transaction->user->notify(
                new AccountDeliveredNotification($transaction)
            );
        } catch (\Exception $e) {
            Log::warning('Notifikasi delivery gagal', ['error' => $e->getMessage()]);
        }

        Log::info('Akun berhasil dikirim otomatis', [
            'transaction_id' => $transaction->id,
            'account_id' => $accountData->id,
        ]);
    }

    /**
     * Stok habis: minta admin kirim manual
     */
    private function requireManualDelivery(Transaction $transaction): void
    {
        $transaction->update([
            'delivery_status' => 'manual_processing'
        ]);

        // Notifikasi admin (opsional)
        try {
            $admins = \App\Models\User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new ManualDeliveryRequiredNotification($transaction));
            }
        } catch (\Exception $e) {
            Log::error('Notifikasi admin gagal', ['error' => $e->getMessage()]);
        }

        Log::info('Stok habis, perlu kirim manual', [
            'transaction_id' => $transaction->id,
        ]);
    }

    /**
     * Admin kirim akun manual lewat form
     */
    public function manualDelivery(Transaction $transaction, array $accountDetails): bool
    {
        try {
            DB::beginTransaction();

            // Simpan data akun baru ke tabel account_data
            AccountData::create([
                'product_id' => $transaction->product_id,
                'transaction_id' => $transaction->id,
                'email' => $accountDetails['email'],
                'password' => $accountDetails['password'],
                'additional_info' => $accountDetails['additional_info'] ?? null,
                'is_sold' => true,
                'delivered_at' => now(),
            ]);

            // Update transaksi
            $transaction->update([
                'delivery_status' => 'manual_delivered',
                'notes' => ($transaction->notes ?? '') . "\nManual delivery: " . now()->format('Y-m-d H:i:s')
            ]);

            DB::commit();

            Log::info('Manual delivery berhasil', [
                'transaction_id' => $transaction->id,
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Manual delivery gagal', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Retry delivery untuk akun yang gagal
     */
    public function retryFailedDelivery(AccountData $accountData): bool
    {
        try {
            DB::beginTransaction();

            if (!$accountData->transaction || $accountData->is_sold) {
                return false;
            }

            $transaction = $accountData->transaction;

            $accountData->update([
                'is_sold' => true,
                'delivered_at' => now(),
            ]);

            $transaction->update([
                'delivery_status' => 'auto_delivered'
            ]);

            DB::commit();

            Log::info('Retry delivery berhasil', [
                'account_id' => $accountData->id,
                'transaction_id' => $transaction->id,
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Retry delivery gagal', ['error' => $e->getMessage()]);
            return false;
        }
    }
}