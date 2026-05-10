<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappLog;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class WhatsappController extends Controller
{
    public function index(): View
    {
        $logs = WhatsappLog::latest()->paginate(20);

        $stats = [
            'total' => WhatsappLog::count(),
            'sent' => WhatsappLog::where('status', 'sent')->count(),
            'failed' => WhatsappLog::where('status', 'failed')->count(),
            'today' => WhatsappLog::whereDate('created_at', today())->count(),
        ];

        return view('pages.admin.whatsapp.index', compact('logs', 'stats'));
    }

    /**
     * Kirim pesan WA manual
     */
    public function send(Request $request, WhatsappService $wa): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string|min:10|max:20',
            'message' => 'required|string|max:4000',
        ]);

        $result = $wa->send($request->phone, $request->message, 'manual');

        return redirect()->route('admin.whatsapp.index')
            ->with($result ? 'success' : 'error',
                $result ? 'Pesan WA berhasil dikirim!' : 'Gagal mengirim pesan WA.');
    }

    /**
     * Test koneksi WA
     */
    public function test(WhatsappService $wa): RedirectResponse
    {
        $adminPhone = config('services.whatsapp.admin_phone', '');
        if (empty($adminPhone)) {
            return back()->with('error', 'Admin phone belum di set di .env (WA_ADMIN_PHONE)');
        }

        $result = $wa->send($adminPhone, '✅ Test notifikasi WhatsApp berhasil! - ' . config('branding.name'), 'test');

        return back()->with($result ? 'success' : 'error',
            $result ? 'Test WA berhasil!' : 'Test WA gagal. Cek konfigurasi.');
    }
}
