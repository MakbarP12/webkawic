<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('status', 'active')->count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_transactions' => Transaction::count(),
            'pending_transactions' => Transaction::where('status', 'pending')->count(),
            'paid_transactions' => Transaction::where('status', 'paid')->count(),
            'total_revenue' => Transaction::where('status', 'paid')->sum('amount'),
            'manual_delivery_pending' => Transaction::where('delivery_status', 'manual_processing')->count(),
        ];

        $recentTransactions = Transaction::with(['user', 'product'])
            ->latest()
            ->limit(10)
            ->get();

        $recentProducts = Product::with(['category', 'primaryImage'])
            ->latest()
            ->limit(5)
            ->get();

        return view('pages.admin.dashboard.index', compact('stats', 'recentTransactions', 'recentProducts'));
    }
}
