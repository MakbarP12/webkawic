<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(): View
    {
        $chatUsers = User::whereHas('chats')
            ->withCount(['chats as unread_count' => function ($q) {
                $q->where('sender_type', 'user')->where('is_read', false);
            }])
            ->with(['chats' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->get()
            ->sortByDesc(function ($user) {
                return $user->chats->first()?->created_at;
            });

        $totalUnread = Chat::where('sender_type', 'user')->where('is_read', false)->count();

        return view('pages.admin.chats.index', compact('chatUsers', 'totalUnread'));
    }

    public function show(User $user): View
    {
        $messages = Chat::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();

        Chat::where('user_id', $user->id)
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('pages.admin.chats.show', compact('user', 'messages'));
    }

    // FIX: Tambah return type + Auth::id()
    public function reply(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        Chat::create([
            'user_id' => $user->id,
            'sender_type' => 'admin',
            'admin_id' => Auth::id(),
            'message' => $request->message,
            'is_read' => false,
        ]);

        return back()->with('success', 'Pesan terkirim.');
    }

    public function close(User $user): RedirectResponse
    {
        $deleted = Chat::where('user_id', $user->id)->delete();

        return redirect()->route('admin.chats.index')
            ->with('success', "Chat {$user->name} berhasil dihapus ({$deleted} pesan dihapus dari database).");
    }

    public function getMessages(User $user): JsonResponse
    {
        $messages = Chat::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_type' => $msg->sender_type,
                    'message' => $msg->message,
                    'is_read' => $msg->is_read,
                    'created_at' => $msg->created_at->format('d M Y H:i'),
                ];
            });

        Chat::where('user_id', $user->id)
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => $messages,
        ]);
    }
}