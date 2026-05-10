<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Chat | {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        {!! $siteCssVars ?? '' !!}
        body { background-color: var(--bg-color, #0b0e14); }
        .gamer-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-dynamic { color: var(--primary-color, #6366f1); }
        .btn-dynamic { background: linear-gradient(135deg, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6)); border: none; }
        .btn-dynamic:hover { filter: brightness(1.15); }
        .msg-user { background: color-mix(in srgb, var(--primary-color, #6366f1) 15%, transparent); border: 1px solid color-mix(in srgb, var(--primary-color, #6366f1) 25%, transparent); }
        .msg-admin { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); }
        .chat-container { height: calc(100vh - 280px); min-height: 400px; }
    </style>
</head>
<body class="min-h-screen text-gray-200">

    @include('partials.navbar', ['activePage' => 'chat'])

    <div class="container mx-auto px-4 py-6 max-w-3xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white">Live Chat</h1>
                <p class="text-gray-400 text-sm">Customer Support</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm text-dynamic">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="gamer-card rounded-2xl overflow-hidden">
            <!-- Chat Header -->
            <div class="p-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-green-400 to-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-white">Customer Support</p>
                    <p class="text-xs text-green-400">Online</p>
                </div>
            </div>

            <!-- Messages -->
            <div id="chat-messages" class="chat-container overflow-y-auto p-4 space-y-4">
                @if($messages->count() === 0)
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <p class="text-gray-400 mb-2">Belum ada pesan</p>
                        <p class="text-gray-500 text-sm">Mulai percakapan dengan mengirim pesan di bawah</p>
                    </div>
                @endif

                @foreach($messages as $msg)
                    <div class="flex {{ $msg->sender_type === 'user' ? 'justify-end' : 'justify-start' }}">
                        <div class="{{ $msg->sender_type === 'user' ? 'msg-user' : 'msg-admin' }} rounded-2xl px-4 py-3 max-w-[80%]">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-semibold {{ $msg->sender_type === 'user' ? 'text-dynamic' : 'text-green-400' }}">
                                    {{ $msg->sender_type === 'user' ? 'Anda' : 'Admin' }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                            <p class="text-sm text-gray-200 whitespace-pre-line">{{ $msg->message }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Input -->
            <div class="border-t border-white/10 p-4">
                <form action="{{ route('chat.send') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="message" placeholder="Ketik pesan Anda..." required maxlength="2000"
                        class="input input-bordered bg-white/5 border-white/10 flex-1 focus:border-[var(--primary-color)]" autocomplete="off" />
                    <button type="submit" class="btn btn-dynamic text-white">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Kirim
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-4 text-center text-xs text-gray-600">
            Admin kami akan membalas pesan Anda secepat mungkin.
        </div>
    </div>

    <script>
        // Auto-scroll to bottom
        const chatContainer = document.getElementById('chat-messages');
        if (chatContainer) chatContainer.scrollTop = chatContainer.scrollHeight;

        // Auto-refresh messages every 10 seconds
        setInterval(() => {
            fetch('{{ route("chat.messages") }}')
                .then(r => r.json())
                .then(data => {
                    if (data.messages && data.messages.length > 0) {
                        let html = '';
                        data.messages.forEach(msg => {
                            const isUser = msg.sender_type === 'user';
                            html += `<div class="flex ${isUser ? 'justify-end' : 'justify-start'}">
                                <div class="${isUser ? 'msg-user' : 'msg-admin'} rounded-2xl px-4 py-3 max-w-[80%]">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-semibold ${isUser ? 'text-dynamic' : 'text-green-400'}">${isUser ? 'Anda' : 'Admin'}</span>
                                        <span class="text-xs text-gray-500">${msg.created_at}</span>
                                    </div>
                                    <p class="text-sm text-gray-200 whitespace-pre-line">${msg.message.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>
                                </div>
                            </div>`;
                        });
                        chatContainer.innerHTML = html;
                        chatContainer.scrollTop = chatContainer.scrollHeight;
                    }
                })
                .catch(() => {});
        }, 10000);
    </script>
</body>
</html>
