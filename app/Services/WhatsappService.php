<?php

namespace App\Services;

use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * WhatsApp Gateway Service
 *
 * Mendukung multiple provider: fonnte, wablas, woowa, starsender
 * Konfigurasi di .env:
 *   WHATSAPP_PROVIDER=fonnte
 *   WHATSAPP_API_KEY=your-api-key
 *   WHATSAPP_SENDER=628xxxxxxxxxx
 */
class WhatsappService
{
    private string $provider;
    private string $apiKey;
    private string $sender;

    public function __construct()
    {
        $this->provider = config('services.whatsapp.provider', 'fonnte');
        $this->apiKey = config('services.whatsapp.api_key', '');
        $this->sender = config('services.whatsapp.sender', '');
    }

    /**
     * Kirim pesan WhatsApp
     */
    public function send(string $phone, string $message, ?string $refType = null, ?int $refId = null): bool
    {
        $phone = $this->formatPhone($phone);

        if (empty($this->apiKey)) {
            Log::warning('WhatsApp API key not configured');
            return false;
        }

        $log = WhatsappLog::create([
            'phone' => $phone,
            'message' => $message,
            'status' => 'pending',
            'provider' => $this->provider,
            'reference_type' => $refType,
            'reference_id' => $refId,
        ]);

        try {
            $response = match ($this->provider) {
                'fonnte' => $this->sendViaFonnte($phone, $message),
                'wablas' => $this->sendViaWablas($phone, $message),
                'woowa' => $this->sendViaWoowa($phone, $message),
                'starsender' => $this->sendViaStarsender($phone, $message),
                default => throw new \Exception("Unknown WA provider: {$this->provider}"),
            };

            $log->update([
                'status' => $response['success'] ? 'sent' : 'failed',
                'response_data' => $response['data'] ?? null,
            ]);

            return $response['success'];
        } catch (\Exception $e) {
            Log::error('WhatsApp send failed', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            $log->update([
                'status' => 'failed',
                'response_data' => ['error' => $e->getMessage()],
            ]);

            return false;
        }
    }

    /**
     * Kirim notif transaksi baru
     */
    public function sendTransactionNotification(\App\Models\Transaction $transaction): bool
    {
        $user = $transaction->user;
        if (!$user?->phone) return false;

        $message = $this->buildTransactionMessage($transaction);
        return $this->send($user->phone, $message, 'transaction', $transaction->id);
    }

    /**
     * Kirim notif pembayaran berhasil
     */
    public function sendPaymentSuccessNotification(\App\Models\Transaction $transaction): bool
    {
        $user = $transaction->user;
        if (!$user?->phone) return false;

        $productName = $transaction->product?->title ?? 'Produk';
        $amount = number_format((float) $transaction->amount, 0, ',', '.');

        $message = "✅ *Pembayaran Berhasil!*\n\n"
            . "Kode: {$transaction->transaction_code}\n"
            . "Produk: {$productName}\n"
            . "Total: Rp {$amount}\n\n"
            . "Data akun akan segera dikirim ke dashboard Anda.\n\n"
            . "Terima kasih telah berbelanja di " . config('branding.name', 'GamerStore') . "! 🎮";

        return $this->send($user->phone, $message, 'transaction', $transaction->id);
    }

    /**
     * Kirim notif akun terkirim
     */
    public function sendAccountDeliveredNotification(\App\Models\Transaction $transaction): bool
    {
        $user = $transaction->user;
        if (!$user?->phone) return false;

        $message = "📦 *Akun Sudah Dikirim!*\n\n"
            . "Kode: {$transaction->transaction_code}\n"
            . "Produk: " . ($transaction->product?->title ?? '-') . "\n\n"
            . "Detail akun bisa dilihat di Dashboard.\n"
            . "Jika ada masalah, hubungi admin.\n\n"
            . "Terima kasih! 🎮";

        return $this->send($user->phone, $message, 'transaction', $transaction->id);
    }

    /**
     * Kirim notif ke admin
     */
    public function notifyAdmin(string $message): bool
    {
        $adminPhone = config('services.whatsapp.admin_phone', '');
        if (empty($adminPhone)) return false;

        return $this->send($adminPhone, $message, 'admin');
    }

    // ========================= PROVIDER IMPLEMENTATIONS =========================

    private function sendViaFonnte(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
        ])->post('https://api.fonnte.com/send', [
            'target' => $phone,
            'message' => $message,
        ]);

        return [
            'success' => $response->successful() && ($response->json('status') ?? false),
            'data' => $response->json(),
        ];
    }

    private function sendViaWablas(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
        ])->post('https://pati.wablas.com/api/send-message', [
            'phone' => $phone,
            'message' => $message,
        ]);

        return [
            'success' => $response->successful(),
            'data' => $response->json(),
        ];
    }

    private function sendViaWoowa(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->post('https://api.woowa.id/api/sendmessage', [
            'phone_no' => $phone,
            'key' => $this->apiKey,
            'message' => $message,
        ]);

        return [
            'success' => $response->successful(),
            'data' => $response->json(),
        ];
    }

    private function sendViaStarsender(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
        ])->post('https://starsender.online/api/sendText', [
            'messageData' => [
                'to' => $phone,
                'body' => $message,
            ],
        ]);

        return [
            'success' => $response->successful(),
            'data' => $response->json(),
        ];
    }

    // ========================= HELPERS =========================

    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        return $phone;
    }

    private function buildTransactionMessage(\App\Models\Transaction $transaction): string
    {
        $amount = number_format((float) $transaction->amount, 0, ',', '.');
        $productName = $transaction->product?->title ?? 'Produk';

        return "🛒 *Pesanan Baru!*\n\n"
            . "Kode: {$transaction->transaction_code}\n"
            . "Produk: {$productName}\n"
            . "Total: Rp {$amount}\n"
            . "Status: Menunggu Pembayaran\n\n"
            . "Segera selesaikan pembayaran sebelum expired.\n\n"
            . config('branding.name', 'GamerStore') . " 🎮";
    }
}
