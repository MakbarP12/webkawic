@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.chats.index') }}" class="text-gray-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white">{{ $user->name }}</h1>
                    <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        {{-- Hapus Chat Button --}}
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.chats.close', $user) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-error btn-sm gap-1 text-white font-bold" onclick="return confirm('Hapus semua chat dengan {{ $user->name }}? Semua pesan akan dihapus permanen dari database.')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Hapus Chat
                </button>
            </form>
        </div>
    </div>

    <div class="admin-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="50">
        <!-- Messages -->
        <div id="chat-messages" class="p-6 space-y-4 overflow-y-auto" style="height: calc(100vh - 420px); min-height: 400px;">
            @if($messages->count() === 0)
                <div class="text-center py-12">
                    <p class="text-gray-500">Belum ada pesan dari user ini</p>
                </div>
            @endif

            @foreach($messages as $msg)
                <div class="flex {{ $msg->sender_type === 'admin' ? 'justify-end' : 'justify-start' }}">
                    <div class="{{ $msg->sender_type === 'admin' ? 'bg-indigo-500/15 border border-indigo-500/25' : 'bg-white/5 border border-white/10' }} rounded-2xl px-4 py-3 max-w-[75%]">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-semibold {{ $msg->sender_type === 'admin' ? 'text-cyan-400' : 'text-gray-300' }}">
                                {{ $msg->sender_type === 'admin' ? 'Admin' : $user->name }}
                            </span>
                            <span class="text-xs text-gray-500">{{ $msg->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-sm text-gray-200 whitespace-pre-line">{{ $msg->message }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Reply Form -->
        <div class="border-t border-white/10 p-4">
            <form action="{{ route('admin.chats.reply', $user) }}" method="POST" class="flex gap-3">
                @csrf
                <input type="text" name="message" placeholder="Ketik balasan..." required maxlength="2000"
                    class="admin-input flex-1 rounded-xl px-4 py-3" autocomplete="off" />
                <button type="submit" class="btn-primary-glow px-6 py-3 rounded-xl font-semibold text-white flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const chatContainer = document.getElementById('chat-messages');
    if (chatContainer) chatContainer.scrollTop = chatContainer.scrollHeight;

    // Auto-refresh every 8 seconds
    setInterval(() => {
        fetch('{{ route("admin.chats.messages", $user) }}')
            .then(r => r.json())
            .then(data => {
                if (data.messages) {
                    let html = '';
                    data.messages.forEach(msg => {
                        const isAdmin = msg.sender_type === 'admin';
                        html += `<div class="flex ${isAdmin ? 'justify-end' : 'justify-start'}">
                            <div class="${isAdmin ? 'bg-indigo-500/15 border border-indigo-500/25' : 'bg-white/5 border border-white/10'} rounded-2xl px-4 py-3 max-w-[75%]">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-semibold ${isAdmin ? 'text-cyan-400' : 'text-gray-300'}">${isAdmin ? 'Admin' : '{{ $user->name }}'}</span>
                                    <span class="text-xs text-gray-500">${msg.created_at}</span>
                                </div>
                                <p class="text-sm text-gray-200 whitespace-pre-line">${msg.message.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>
                            </div>
                        </div>`;
                    });
                    const wasAtBottom = chatContainer.scrollHeight - chatContainer.scrollTop <= chatContainer.clientHeight + 50;
                    chatContainer.innerHTML = html;
                    if (wasAtBottom) chatContainer.scrollTop = chatContainer.scrollHeight;
                }
            }).catch(() => {});
    }, 8000);
</script>
@endpush
@endsection
