<div class="card bg-base-100/50 backdrop-blur-sm shadow-xl neon-border">
    <div class="card-body p-0">
        <!-- Chat Header -->
        <div class="bg-linear-to-r from-cyan-600 to-purple-600 p-4 rounded-t-2xl">
            <h3 class="font-bold text-lg title-font flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                Support Chat
            </h3>
            <p class="text-sm opacity-90">Transaction #{{ $transaction->transaction_code ?? $transaction->id }}</p>
        </div>

        <!-- Messages Container -->
        <div class="h-96 overflow-y-auto p-4 space-y-3" id="chat-messages">
            @forelse($messages as $index => $message)
                @php
                    $isAdmin = ($message['sender_type'] ?? '') === 'admin';
                    $userName = $message['user']['name'] ?? 'User';
                    $userAvatar = $message['user']['avatar'] ?? null;
                    $messageTime = \Carbon\Carbon::parse($message['created_at'] ?? now())->format('H:i');
                @endphp
                <div class="chat {{ $isAdmin ? 'chat-start' : 'chat-end' }}" wire:key="msg-{{ $message['id'] ?? $index }}">
                    <div class="chat-image avatar">
                        <div class="w-10 rounded-full ring ring-{{ $isAdmin ? 'cyan' : 'purple' }}-400 ring-offset-base-100 ring-offset-2">
                            @if($isAdmin)
                                <div class="bg-linear-to-br from-cyan-500 to-blue-600 w-full h-full flex items-center justify-center text-white font-bold">
                                    A
                                </div>
                            @else
                                <img 
                                    src="{{ $userAvatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=random' }}" 
                                    alt="{{ $userName }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                />
                            @endif
                        </div>
                    </div>
                    <div class="chat-header text-xs mb-1 {{ $isAdmin ? 'text-cyan-400' : 'text-purple-400' }}">
                        {{ $isAdmin ? 'Support Admin' : $userName }}
                        <time class="text-xs opacity-50 ml-1">{{ $messageTime }}</time>
                    </div>
                    <div class="chat-bubble {{ $isAdmin ? 'chat-bubble-info' : 'chat-bubble-primary' }}">
                        {{ $message['message'] }}
                    </div>
                </div>
            @empty
                <div class="text-center py-10 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <p class="font-medium">No messages yet</p>
                    <p class="text-sm">Start a conversation with support</p>
                </div>
            @endforelse
        </div>

        <!-- Message Input -->
        <div class="p-4 border-t border-cyan-500/20">
            <form wire:submit.prevent="sendMessage" class="flex gap-2">
                <input 
                    type="text" 
                    placeholder="Type your message..." 
                    class="input input-bordered flex-1 bg-base-100/50 backdrop-blur-sm neon-border focus:outline-none focus:ring-2 focus:ring-cyan-500/50"
                    wire:model="newMessage"
                    maxlength="1000"
                    autocomplete="off"
                />
                <button 
                    type="submit" 
                    class="btn btn-neon"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="sendMessage">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                        </svg>
                    </span>
                    <span wire:loading wire:target="sendMessage" class="loading loading-spinner loading-sm"></span>
                </button>
            </form>
            <p class="text-xs text-gray-500 mt-2 flex justify-between items-center">
                <span>Press Enter to send • Max 1000 characters</span>
                <span wire:loading wire:target="sendMessage" class="text-cyan-400 animate-pulse">Sending...</span>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function scrollToBottom() {
        const chatMessages = document.getElementById('chat-messages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    // Scroll on initial load
    document.addEventListener('DOMContentLoaded', scrollToBottom);

    // Auto-scroll when new messages added (send OR receive via echo)
    const chatContainer = document.getElementById('chat-messages');
    if (chatContainer) {
        const observer = new MutationObserver(() => {
            scrollToBottom();
        });
        observer.observe(chatContainer, { childList: true, subtree: true });
    }

    // Backup: scroll on message-sent event
    Livewire.on('message-sent', () => {
        setTimeout(scrollToBottom, 100);
    });
</script>
@endpush