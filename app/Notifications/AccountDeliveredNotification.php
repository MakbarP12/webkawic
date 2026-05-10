<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AccountDeliveredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Transaction $transaction
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
{
    $account = $this->transaction->accountData->first();

    $mail = (new MailMessage)
        ->subject('✅ Akun Berhasil Dikirim - ' . $this->transaction->transaction_code)
        ->greeting('Halo, ' . $this->transaction->user->name . '!')
        ->line('Pembayaran kamu telah dikonfirmasi dan akun game sudah siap digunakan.')
        ->line('**Produk:** ' . $this->transaction->product->title)
        ->line('**Kode Transaksi:** ' . $this->transaction->transaction_code);

    if ($account && $account->email) {
        $mail->line('---')
             ->line('**Email Akun:** ' . $account->email)
             ->line('**Password Akun:** ' . $account->password);

        if ($account->additional_info) {
            $mail->line('**Info Tambahan:** ' . $account->additional_info);
        }
    }

    $mail->line('---')
         ->line('⚠️ Segera ganti password setelah login untuk keamanan akun kamu.')
         ->action('Lihat Detail Transaksi', route('transaction.show', $this->transaction->id))
         ->line('Terima kasih sudah berbelanja!');

    return $mail;
}
    public function toArray($notifiable): array
    {
        return [
            'transaction_id' => $this->transaction->id,
            'transaction_code' => $this->transaction->transaction_code,
            'product_title' => $this->transaction->product->title,
            'customer_name' => $this->transaction->user->name,
            'message' => 'Manual delivery required for transaction ' . $this->transaction->transaction_code
        ];
    }
}