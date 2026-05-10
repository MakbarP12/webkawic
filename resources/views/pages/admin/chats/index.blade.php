@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-white">Live Chat</h1>
            <p class="text-gray-400 mt-1">Kelola percakapan dengan pelanggan</p>
        </div>
        @if($totalUnread > 0)
        <div class="badge badge-lg badge-error font-bold">{{ $totalUnread }} pesan belum dibaca</div>
        @endif
    </div>

    <div class="admin-card overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        @if($chatUsers->count() > 0)
        <div class="divide-y divide-gray-700/50">
            @foreach($chatUsers as $user)
            <a href="{{ route('admin.chats.show', $user) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-white/5 transition group">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-semibold text-white group-hover:text-cyan-400 transition truncate">{{ $user->name }}</h3>
                        @if($user->chats->first())
                        <span class="text-xs text-gray-500 flex-shrink-0">{{ $user->chats->first()->created_at->diffForHumans() }}</span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between gap-2 mt-1">
                        <p class="text-sm text-gray-400 truncate">
                            @if($user->chats->first())
                                {{ $user->chats->first()->sender_type === 'admin' ? 'Anda: ' : '' }}{{ Str::limit($user->chats->first()->message, 60) }}
                            @endif
                        </p>
                        @if($user->unread_count > 0)
                        <span class="badge badge-sm badge-error font-bold flex-shrink-0">{{ $user->unread_count }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ $user->email }}</p>
                </div>
                <svg class="w-5 h-5 text-gray-600 group-hover:text-cyan-400 transition flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <p class="text-gray-400 text-lg">Belum ada percakapan</p>
            <p class="text-gray-500 text-sm mt-1">Pesan dari pelanggan akan muncul di sini</p>
        </div>
        @endif
    </div>
</div>
@endsection
