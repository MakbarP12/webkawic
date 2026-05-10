<?php

namespace App\Livewire;

use App\Models\Message;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatBox extends Component
{
    public Transaction $transaction;
    public string $newMessage = '';
    public array $messages = [];

    public function mount(Transaction $transaction): void
    {
        // Opsional: tambahkan policy kalau ada
        // $this->authorize('view', $transaction);

        $this->transaction = $transaction;
        $this->loadMessages();
    }

    public function loadMessages(): void
    {
        $this->messages = $this->transaction->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->toArray();

        $this->markOpponentMessagesAsRead();
    }

    /**
     * Mark messages from the opponent as read.
     * Kalau user yang buka → mark admin messages as read.
     * Kalau admin yang buka → mark user messages as read.
     */
    protected function markOpponentMessagesAsRead(): void
    {
        $opponentType = $this->getOpponentType();

        $this->transaction->messages()
            ->where('sender_type', $opponentType)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    protected function getOpponentType(): string
    {
        $user = Auth::user();

        if (!$user) {
            return 'admin';
        }

        return $user->role === 'admin' ? 'user' : 'admin';
    }

    public function sendMessage(): void
    {
        $this->validate([
            'newMessage' => 'required|string|max:1000'
        ]);

        $user = Auth::user();

        if (!$user) {
            return;
        }

        Message::create([
            'transaction_id' => $this->transaction->id,
            'user_id' => $user->id,
            'sender_type' => $user->role === 'admin' ? 'admin' : 'user',
            'message' => $this->newMessage,
            'is_read' => false
        ]);

        $this->newMessage = '';
        $this->loadMessages();

        $this->dispatch('message-sent', transactionId: $this->transaction->id);
    }

    #[On('echo:transactions.{transaction.id},MessageSent')]
    public function onMessageReceived(): void
    {
        $this->loadMessages();
    }

    public function render()
    {
        return view('livewire.chat-box');
    }
}