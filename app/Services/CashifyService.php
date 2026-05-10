<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CashifyService
{
    protected $licenseKey;
    protected $qrisId;
    protected $baseUrl;
    protected $packageIds;
    protected $expiredMinutes;

    public function __construct()
    {
        $this->licenseKey     = config('services.cashify.api_key', '');
        $this->qrisId         = config('services.cashify.qris_id', '');
        $this->baseUrl        = rtrim(config('services.cashify.base_url', 'https://cashify.my.id'), '/');
        $this->packageIds     = config('services.cashify.package_ids', ['id.dana']);
        $this->expiredMinutes = (int) config('services.cashify.expired_minutes', 15);
    }

    public function createPayment(array $data): ?array
    {
        if (empty($this->licenseKey) || empty($this->qrisId)) {
            return ['error' => 'Credential Cashify belum diatur'];
        }

        $amount = (int) round($data['amount'] ?? 0);
        if ($amount <= 0) return ['error' => 'Amount tidak valid'];

        $payload = [
            'id'               => $this->qrisId,
            'amount'           => $amount,
            'useUniqueCode'    => true,
            'packageIds'       => $this->packageIds,
            'expiredInMinutes' => $data['expired_in_minutes'] ?? $this->expiredMinutes,
        ];

        try {
            $response = Http::withHeaders([
                'x-license-key' => $this->licenseKey,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])->post($this->baseUrl . '/api/generate/qris', $payload);

            $body = $response->json();

            if (isset($body['status']) && $body['status'] != 200) {
                return ['error' => $body['message'] ?? 'Error dari Cashify'];
            }

            if (!$response->successful() || !isset($body['data'])) {
                return ['error' => 'Response tidak valid dari Cashify'];
            }

            $result = $body['data'];

            return [
                'qr_string'          => $result['qr_string'] ?? null,
                'transactionId'      => $result['transactionId'] ?? null,
                'originalAmount'     => $result['originalAmount'] ?? $amount,
                'totalAmount'        => $result['totalAmount'] ?? $amount,
                'uniqueNominal'      => $result['uniqueNominal'] ?? 0,
                'expired_in_minutes' => $payload['expiredInMinutes'],
            ];
        } catch (\Exception $e) {
            Log::error('Cashify createPayment', ['error' => $e->getMessage()]);
            return ['error' => 'Koneksi ke Cashify gagal: ' . $e->getMessage()];
        }
    }

    public function checkStatus(string $transactionId): ?array
    {
        if (empty($this->licenseKey)) return null;

        try {
            $response = Http::withHeaders([
                'x-license-key' => $this->licenseKey,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])->post($this->baseUrl . '/api/generate/check-status', [
                'transactionId' => $transactionId,
            ]);

            Log::info('Cashify checkStatus', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('Cashify checkStatus', ['error' => $e->getMessage()]);
        }
        return null;
    }

    public function calculateFee(float $amount): array
    {
        return ['fee' => 0, 'total' => $amount];
    }
}