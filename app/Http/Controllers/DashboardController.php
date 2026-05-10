<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $transactionsQuery = $user->transactions()
            ->with('product.primaryImage')
            ->latest();

        $transactions = $transactionsQuery->limit(5)->get();

        $stats = [
            'total_orders' => $user->transactions()->count(),
            'completed_orders' => $user->transactions()->where('status', 'paid')->count(),
            'pending_orders' => $user->transactions()->where('status', 'pending')->count(),
            'total_spent' => $user->transactions()->where('status', 'paid')->sum('amount'),
        ];

        $unreadChats = Chat::where('user_id', $user->id)
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->count();

        return view('pages.dashboard.index', compact('transactions', 'stats', 'unreadChats'));
    }
}