<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class OrderProcessingNotification extends Notification implements ShouldQueue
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
        return (new MailMessage)
            ->subject('Your Order is Being Processed - ' . $this->transaction->transaction_code)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your payment has been confirmed and your order is now being processed.')
            ->line('**Product:** ' . $this->transaction->product->title)
            ->line('**Transaction:** ' . $this->transaction->transaction_code)
            ->line('')
            ->line('Our team will deliver your account details shortly. You can communicate with us through the chat feature in your transaction page.')
            ->action('View Transaction', route('transaction.show', $this->transaction->id))
            ->line('Thank you for your patience!');
    }

    public function toArray($notifiable): array
    {
        return [
            'transaction_id' => $this->transaction->id,
            'transaction_code' => $this->transaction->transaction_code,
            'product_title' => $this->transaction->product->title,
            'message' => 'Your order is being processed.'
        ];
    }
}