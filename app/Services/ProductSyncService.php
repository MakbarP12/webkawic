<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SyncLog;
use App\Models\VendorProduct;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Auto Sync produk dari vendor ke lokal
 *
 * Mendukung vendor: digiflazz, vip-reseller, custom
 * Konfigurasi di .env:
 *   VENDOR_NAME=digiflazz
 *   VENDOR_API_KEY=...
 *   VENDOR_USERNAME=...
 *   VENDOR_MARKUP_PERCENT=10
 */
class ProductSyncService
{
    private string $vendor;
    private string $apiKey;
    private string $username;
    private float $markupPercent;

    public function __construct()
    {
        $this->vendor = config('services.vendor.name', 'digiflazz');
        $this->apiKey = config('services.vendor.api_key', '');
        $this->username = config('services.vendor.username', '');
        $this->markupPercent = (float) config('services.vendor.markup_percent', 10);
    }

    /**
     * Sync semua produk dari vendor
     */
    public function syncAll(): SyncLog
    {
        $log = SyncLog::create([
            'vendor_name' => $this->vendor,
            'status' => 'running',
        ]);

        try {
            $vendorProducts = $this->fetchVendorProducts();

            $synced = 0;
            $updated = 0;
            $errors = 0;
            $details = [];

            foreach ($vendorProducts as $vp) {
                try {
                    $result = $this->syncProduct($vp);
                    $synced++;
                    if ($result['updated']) $updated++;
                    $details[] = $result;
                } catch (\Exception $e) {
                    $errors++;
                    $details[] = ['sku' => $vp['sku'] ?? 'unknown', 'error' => $e->getMessage()];
                }
            }

            $log->update([
                'total_synced' => $synced,
                'total_updated' => $updated,
                'total_errors' => $errors,
                'status' => 'completed',
                'details' => $details,
            ]);
        } catch (\Exception $e) {
            Log::error('Product sync failed', ['error' => $e->getMessage()]);
            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }

        return $log;
    }

    /**
     * Ambil daftar produk dari vendor API
     */
    private function fetchVendorProducts(): array
    {
        return match ($this->vendor) {
            'digiflazz' => $this->fetchDigiflazz(),
            'vip-reseller' => $this->fetchVipReseller(),
            default => $this->fetchCustomVendor(),
        };
    }

    /**
     * Sync 1 produk: update harga & status lokal
     */
    private function syncProduct(array $vendorData): array
    {
        $sku = $vendorData['sku'] ?? $vendorData['buyer_sku_code'] ?? '';
        $vendorPrice = (float) ($vendorData['price'] ?? $vendorData['sell_price'] ?? 0);
        $vendorStatus = ($vendorData['status'] ?? $vendorData['buyer_product_status'] ?? true) ? 'active' : 'inactive';

        $vendorProduct = VendorProduct::where('vendor_name', $this->vendor)
            ->where('vendor_sku', $sku)
            ->first();

        $updated = false;

        if ($vendorProduct) {
            $oldPrice = (float) $vendorProduct->vendor_price;
            $oldStatus = $vendorProduct->vendor_status;

            $vendorProduct->update([
                'vendor_price' => $vendorPrice,
                'vendor_status' => $vendorStatus,
                'last_synced_at' => now(),
                'vendor_data' => $vendorData,
            ]);

            // Update harga lokal produk (vendor price + markup)
            if ($oldPrice != $vendorPrice || $oldStatus != $vendorStatus) {
                $updated = true;
                $localPrice = $vendorPrice * (1 + $this->markupPercent / 100);

                $vendorProduct->product->update([
                    'price' => round($localPrice, -2), // pembulatan ratusan
                    'status' => $vendorStatus,
                ]);
            }
        }

        return [
            'sku' => $sku,
            'vendor_price' => $vendorPrice,
            'vendor_status' => $vendorStatus,
            'updated' => $updated,
        ];
    }

    // ========================= VENDOR API IMPLEMENTATIONS =========================

    private function fetchDigiflazz(): array
    {
        $sign = md5($this->username . $this->apiKey . 'pricelist');

        $response = Http::post('https://api.digiflazz.com/v1/price-list', [
            'cmd' => 'prepaid',
            'username' => $this->username,
            'sign' => $sign,
        ]);

        if (!$response->successful()) {
            throw new \Exception('Digiflazz API error: ' . $response->status());
        }

        return $response->json('data', []);
    }

    private function fetchVipReseller(): array
    {
        $response = Http::post('https://vip-reseller.co.id/api/game-feature', [
            'key' => $this->apiKey,
            'sign' => md5($this->apiKey . $this->username),
            'type' => 'services',
            'filter_type' => 'game',
        ]);

        if (!$response->successful()) {
            throw new \Exception('VIP Reseller API error: ' . $response->status());
        }

        return $response->json('data', []);
    }

    private function fetchCustomVendor(): array
    {
        $url = config('services.vendor.api_url', '');
        if (empty($url)) return [];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->get($url);

        return $response->json('data', []);
    }
}
