<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatBotController extends Controller
{
    public function index(): View
    {
        $messages = Chat::where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark admin messages as read
        Chat::where('user_id', Auth::id())
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('pages.chat.index', compact('messages'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        Chat::create([
            'user_id' => Auth::id(),
            'sender_type' => 'user',
            'message' => $request->message,
            'is_read' => false,
        ]);

        // Auto-reply bot (basic FAQ)
        $autoReply = $this->getAutoReply($request->message);
        if ($autoReply) {
            Chat::create([
                'user_id' => Auth::id(),
                'sender_type' => 'admin',
                'message' => $autoReply,
                'is_read' => false,
            ]);
        }

        return back();
    }

    public function getMessages(): JsonResponse
    {
        $messages = Chat::where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($msg) => [
                'id' => $msg->id,
                'sender_type' => $msg->sender_type,
                'message' => $msg->message,
                'is_read' => $msg->is_read,
                'created_at' => $msg->created_at->format('H:i'),
                'created_date' => $msg->created_at->format('d M Y'),
            ]);

        // Mark admin messages as read
        Chat::where('user_id', Auth::id())
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => $messages,
        ]);
    }

    /**
     * Simple auto-reply bot for common questions
     */
    private function getAutoReply(string $message): ?string
    {
        $message = strtolower(trim($message));

        $replies = [
            ['keywords' => ['harga', 'berapa', 'price'], 'reply' => '🎮 Harga produk bisa dilihat langsung di halaman utama. Setiap produk sudah tertera harganya. Ada yang ingin ditanyakan tentang produk tertentu?'],
            ['keywords' => ['bayar', 'pembayaran', 'payment', 'qris', 'transfer'], 'reply' => '💳 Saat ini kami menerima pembayaran via QRIS. Setelah checkout, Anda akan mendapat kode unik. Scan QRIS lalu transfer sesuai nominal + kode unik. Admin akan konfirmasi pembayaran Anda.'],
            ['keywords' => ['kirim', 'delivery', 'akun', 'account', 'kapan'], 'reply' => '📦 Setelah pembayaran dikonfirmasi, akun akan dikirim otomatis ke dashboard Anda. Untuk pengiriman manual, admin biasanya memproses dalam 1-24 jam.'],
            ['keywords' => ['refund', 'batal', 'cancel', 'kembalikan'], 'reply' => '🔄 Untuk permintaan refund atau pembatalan, silakan jelaskan detail masalahnya. Admin akan membantu Anda secepatnya.'],
            ['keywords' => ['halo', 'hai', 'hello', 'hi', 'hey'], 'reply' => '👋 Halo! Selamat datang di customer support. Ada yang bisa kami bantu? Silakan tanyakan apa saja seputar produk, pembayaran, atau pengiriman akun.'],
            ['keywords' => ['terima kasih', 'thanks', 'makasih', 'thx'], 'reply' => '🙏 Sama-sama! Senang bisa membantu. Jika ada pertanyaan lain, jangan ragu untuk bertanya ya!'],
            ['keywords' => ['garansi', 'warranty', 'jaminan'], 'reply' => '🛡️ Semua akun yang kami jual memiliki garansi. Jika ada masalah dengan akun yang Anda beli, segera hubungi kami dan sertakan kode transaksi Anda.'],
            ['keywords' => ['aman', 'safe', 'terpercaya', 'scam', 'penipuan'], 'reply' => '✅ Toko kami terpercaya dan semua transaksi tercatat dalam sistem. Akun dikirim otomatis setelah pembayaran dikonfirmasi. Anda bisa melihat riwayat transaksi di dashboard.'],
        ];

        foreach ($replies as $item) {
            foreach ($item['keywords'] as $keyword) {
                if (str_contains($message, $keyword)) {
                    return $item['reply'];
                }
            }
        }

        return null;
    }
}