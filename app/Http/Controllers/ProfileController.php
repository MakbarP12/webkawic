<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Ambil transaksi dengan pagination
        $transactions = $user->transactions()
            ->with('product')
            ->latest()
            ->paginate(10);

        // FIX: Gunakan single quote (') bukan double quote (") di SQL
        // FIX: Gunakan CASE WHEN standar agar kompatibel dengan semua mode MySQL
        // NOTE: Kalau kolom harga di tabel transactions bukan 'amount', 
        //       ganti 'amount' jadi 'total' atau 'grand_total'
        $statsRaw = $user->transactions()
            ->selectRaw("
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as completed_orders,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as total_spent
            ")
            ->first();

        $stats = [
            'total_orders'     => (int) ($statsRaw->total_orders ?? 0),
            'completed_orders' => (int) ($statsRaw->completed_orders ?? 0),
            'pending_orders'   => (int) ($statsRaw->pending_orders ?? 0),
            'total_spent'      => (float) ($statsRaw->total_spent ?? 0),
        ];

        return view('pages.profile.index', compact('user', 'transactions', 'stats'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        // FIX: Gunakan fill + save agar lebih aman untuk mass assignment
        $user->fill($validated);
        $user->save();

        // FIX: Redirect ke route name, bukan back() 
        //      (mencegah resubmit saat refresh)
        return redirect()->route('profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini salah.'
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile')
            ->with('success', 'Password berhasil diubah.');
    }
}