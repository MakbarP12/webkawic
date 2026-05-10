<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ManualDeliveryRequiredNotification extends Notification implements ShouldQueue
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
            ->subject('Manual Delivery Required - ' . $this->transaction->transaction_code)
            ->greeting('Hello Admin!')
            ->line('A new transaction requires manual delivery.')
            ->line('**Product:** ' . $this->transaction->product->title)
            ->line('**Transaction:** ' . $this->transaction->transaction_code)
            ->line('**Customer:** ' . $this->transaction->user->name)
            ->line('**Amount:** ' . $this->transaction->formatted_amount)
            ->line('')
            ->line('Please deliver the account details to the customer as soon as possible.')
            ->action('Manage Transaction', route('admin.transactions.show', $this->transaction->id))
            ->line('Thank you!');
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