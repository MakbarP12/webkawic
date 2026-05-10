<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function index(): View
    {
        $vouchers = Voucher::withCount('usages')
            ->latest()
            ->paginate(20);

        return view('pages.admin.vouchers.index', compact('vouchers'));
    }

    public function create(): View
    {
        return view('pages.admin.vouchers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:50|unique:vouchers,code',
            'type' => 'required|in:balance,discount_fixed,discount_percent',
            'amount' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'max_usage' => 'required|integer|min:1',
            'per_user_limit' => 'required|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = $validated['code'] ?: Voucher::generateCode();
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['created_by'] = Auth::id(); // FIX: Auth::id()
        $validated['min_purchase'] = $validated['min_purchase'] ?? 0;

        Voucher::create($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dibuat!');
    }

    public function edit(Voucher $voucher): View
    {
        $voucher->load('usages.user');
        return view('pages.admin.vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:vouchers,code,' . $voucher->id,
            'type' => 'required|in:balance,discount_fixed,discount_percent',
            'amount' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'max_usage' => 'required|integer|min:1',
            'per_user_limit' => 'required|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['min_purchase'] = $validated['min_purchase'] ?? 0;

        $voucher->update($validated);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui!');
    }

    public function destroy(Voucher $voucher): RedirectResponse
    {
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus!');
    }

    /**
     * Generate batch vouchers
     */
    public function generateBatch(Request $request): RedirectResponse
    {
        $request->validate([
            'prefix' => 'required|string|max:10',
            'quantity' => 'required|integer|min:1|max:100',
            'type' => 'required|in:balance,discount_fixed,discount_percent',
            'amount' => 'required|numeric|min:0',
            'max_usage' => 'required|integer|min:1',
            'valid_until' => 'nullable|date',
        ]);

        $created = 0;
        for ($i = 0; $i < $request->quantity; $i++) {
            Voucher::create([
                'code' => Voucher::generateCode($request->prefix),
                'type' => $request->type,
                'amount' => $request->amount,
                'max_usage' => $request->max_usage,
                'per_user_limit' => 1,
                'valid_until' => $request->valid_until,
                'is_active' => true,
                'created_by' => Auth::id(), // FIX: Auth::id()
                'description' => "Batch: {$request->prefix}",
            ]);
            $created++;
        }

        return redirect()->route('admin.vouchers.index')
            ->with('success', "{$created} voucher berhasil di-generate!");
    }
}