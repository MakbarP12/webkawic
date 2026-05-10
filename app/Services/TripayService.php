<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TripayService
{
    private string $apiKey;
    private string $privateKey;
    private string $merchantCode;
    private string $baseUrl;
    private array $allowedChannels;

    public function __construct()
    {
        $this->apiKey = config('services.tripay.api_key', '');
        $this->privateKey = config('services.tripay.private_key', '');
        $this->merchantCode = config('services.tripay.merchant_code', '');
        $this->baseUrl = config('services.tripay.sandbox', true)
            ? 'https://tripay.co.id/api-sandbox'
            : 'https://tripay.co.id/api';

        // Parse allowed channels from config (comma-separated)
        $channels = config('services.tripay.allowed_channels', '');
        $this->allowedChannels = $channels
            ? array_map('trim', explode(',', $channels))
            : [];
    }

    /**
     * Get available payment channels from Tripay
     */
    public function getPaymentChannels(): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->get($this->baseUrl . '/merchant/payment-channel');

            if ($response->successful() && $response->json('success')) {
                $channels = $response->json('data', []);
                return $this->filterAllowedChannels($channels);
            }
        } catch (\Exception $e) {
            Log::error('Error getting payment channels', ['error' => $e->getMessage()]);
        }

        // Fallback static channels for development
        $fallback = [
            [
                'group' => 'E-Wallet',
                'code' => 'QRIS',
                'name' => 'QRIS',
                'type' => 'redirect',
                'fee_customer' => ['flat' => 750, 'percent' => 0],
                'total_fee' => ['flat' => 750, 'percent' => 0],
                'icon_url' => 'https://tripay.co.id/images/payment-channel/qris.png',
                'active' => true,
            ],
        ];

        return $this->filterAllowedChannels($fallback);
    }

    /**
     * Filter channels to only allowed ones
     */
    private function filterAllowedChannels(array $channels): array
    {
        if (empty($this->allowedChannels)) {
            return $channels; // No filter, return all
        }

        return array_values(array_filter($channels, function ($ch) {
            return in_array($ch['code'] ?? '', $this->allowedChannels);
        }));
    }

    /**
     * Calculate transaction fee
     */
    public function calculateFee(string $channel, float $amount): array
    {
        $channels = $this->getPaymentChannels();
        $fee = 0;

        foreach ($channels as $ch) {
            if (($ch['code'] ?? '') === $channel) {
                $flatFee = $ch['fee_customer']['flat'] ?? 0;
                $percentFee = $ch['fee_customer']['percent'] ?? 0;
                $fee = $flatFee + ($amount * $percentFee / 100);
                break;
            }
        }

        return [
            'fee' => $fee,
            'amount' => $amount,
            'total' => $amount + $fee,
        ];
    }

    /**
     * Create transaction on Tripay
     */
    public function createTransaction(array $data): ?array
    {
        try {
            $signature = hash_hmac('sha256', $this->merchantCode . $data['merchant_ref'] . $data['amount'], $this->privateKey);

            $payload = [
                'method' => $data['method'],
                'merchant_ref' => $data['merchant_ref'],
                'amount' => $data['amount'],
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'] ?? '',
                'order_items' => $data['order_items'],
                'callback_url' => route('webhook.tripay'),
                'return_url' => $data['return_url'] ?? route('home'),
                'expired_time' => (int) (now()->addDay()->timestamp),
                'signature' => $signature,
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->post($this->baseUrl . '/transaction/create', $payload);

            if ($response->successful() && $response->json('success')) {
                return $response->json('data');
            }

            Log::error('Failed to create Tripay transaction', [
                'response' => $response->json(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Error creating Tripay transaction', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Validate callback signature from Tripay
     */
    public function validateCallbackSignature(?string $signature, $json): bool
    {
        if (empty($this->privateKey)) {
            return true; // Skip validation in development
        }

        $jsonString = is_array($json) ? json_encode($json) : $json;
        $expectedSignature = hash_hmac('sha256', $jsonString, $this->privateKey);

        return hash_equals($expectedSignature, $signature ?? '');
    }
}