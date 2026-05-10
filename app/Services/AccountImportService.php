<?php

namespace App\Services;

use App\Models\AccountData;
use App\Models\Product;
use App\Models\SyncLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountImportService
{
    /**
     * Import accounts from batch file
     */
    public function importAccountsBatch(Product $product, array $accounts, string $batchCode, string $fileName = null): array
    {
        try {
            DB::beginTransaction();

            $results = [
                'total' => 0,
                'imported' => 0,
                'skipped' => 0,
                'errors' => []
            ];

            foreach ($accounts as $lineNumber => $accountData) {
                $results['total']++;

                try {
                    // Check if account already exists
                    $existingAccount = AccountData::where('product_id', $product->id)
                        ->where('source_batch_code', $batchCode)
                        ->where('source_line_number', $lineNumber)
                        ->first();

                    if ($existingAccount) {
                        $results['skipped']++;
                        continue;
                    }

                    // Create account record
                    AccountData::create([
                        'product_id' => $product->id,
                        'source_batch_code' => $batchCode,
                        'source_line_number' => $lineNumber,
                        'delivery_status' => 'pending',
                        'additional_info' => $accountData['info'] ?? null,
                        'is_sold' => false
                    ]);

                    $results['imported']++;

                } catch (\Exception $e) {
                    $results['errors'][] = "Line {$lineNumber}: " . $e->getMessage();
                }
            }

            // Update product stock
            $availableCount = AccountData::where('product_id', $product->id)
                ->where('is_sold', false)
                ->where('delivery_status', 'pending')
                ->count();

            $product->update(['stock' => $availableCount]);

            // Log the sync
            SyncLog::create([
                'vendor_name' => $product->title,
                'total_synced' => $results['imported'],
                'total_updated' => 0,
                'total_errors' => count($results['errors']),
                'status' => count($results['errors']) === 0 ? 'completed' : 'completed',
                'error_message' => count($results['errors']) > 0 ? implode('; ', $results['errors']) : null,
                'details' => [
                    'batch_code' => $batchCode,
                    'file_name' => $fileName,
                    'product_id' => $product->id
                ]
            ]);

            DB::commit();

            Log::info('Batch import completed', [
                'product_id' => $product->id,
                'batch_code' => $batchCode,
                'results' => $results
            ]);

            return $results;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Batch import failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Parse TXT file with account data
     * Expected format: email|password|additional_info (one per line)
     */
    public function parseTxtFile(string $filePath): array
    {
        $accounts = [];
        
        if (!file_exists($filePath)) {
            throw new \Exception("File tidak ditemukan: {$filePath}");
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $lineNumber => $line) {
            $parts = explode('|', trim($line));
            
            if (count($parts) >= 1) {
                $accounts[$lineNumber + 1] = [
                    'email' => isset($parts[0]) ? trim($parts[0]) : '',
                    'password' => isset($parts[1]) ? trim($parts[1]) : '',
                    'info' => isset($parts[2]) ? trim($parts[2]) : null
                ];
            }
        }

        return $accounts;
    }

    /**
     * Get available accounts for product
     */
    public function getAvailableAccounts(Product $product, int $limit = 10): array
    {
        return AccountData::where('product_id', $product->id)
            ->where('is_sold', false)
            ->where('delivery_status', 'pending')
            ->orderBy('created_at')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Get delivery statistics
     */
    public function getDeliveryStats(Product $product): array
    {
        return [
            'total_accounts' => AccountData::where('product_id', $product->id)->count(),
            'available' => AccountData::where('product_id', $product->id)
                ->where('is_sold', false)
                ->where('delivery_status', 'pending')
                ->count(),
            'delivered' => AccountData::where('product_id', $product->id)
                ->where('delivery_status', 'sent')
                ->count(),
            'failed' => AccountData::where('product_id', $product->id)
                ->where('delivery_status', 'failed')
                ->count(),
            'sold' => AccountData::where('product_id', $product->id)
                ->where('is_sold', true)
                ->count()
        ];
    }

    /**
     * Mark accounts as failed delivery
     */
    public function markAsFailedDelivery(AccountData $account, string $reason = null): bool
    {
        try {
            $account->update([
                'delivery_status' => 'failed',
                'additional_info' => ($account->additional_info ? $account->additional_info . ' | ' : '') . 'Failed: ' . ($reason ?? 'Unknown reason')
            ]);

            Log::warning('Account marked as failed delivery', [
                'account_id' => $account->id,
                'reason' => $reason
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to mark account as failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Resync failed deliveries
     */
    public function resyncFailedDeliveries(Product $product): array
    {
        $failedAccounts = AccountData::where('product_id', $product->id)
            ->where('delivery_status', 'failed')
            ->where('is_sold', false)
            ->get();

        $results = [
            'total' => $failedAccounts->count(),
            'resynced' => 0,
            'still_failed' => 0
        ];

        foreach ($failedAccounts as $account) {
            try {
                $account->update([
                    'delivery_status' => 'pending',
                    'additional_info' => ($account->additional_info ? $account->additional_info . ' | ' : '') . 'Resynced at ' . now()
                ]);
                $results['resynced']++;
            } catch (\Exception $e) {
                $results['still_failed']++;
                Log::error('Resync failed for account', ['account_id' => $account->id, 'error' => $e->getMessage()]);
            }
        }

        return $results;
    }
}
