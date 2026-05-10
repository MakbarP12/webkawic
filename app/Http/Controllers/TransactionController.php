<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('pages.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction): View
    {
        // Verify the transaction belongs to the authenticated user
        // $this->authorize('view', $transaction);
        return view('pages.transactions.show', compact('transaction'));
    }
}
