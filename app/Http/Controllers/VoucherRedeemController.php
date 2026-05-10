<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class VoucherRedeemController extends Controller
{
    /**
     * Validasi voucher (AJAX)
     */
    public function check(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        // FIX: Gunakan Auth::check() daripada auth()->check()
        if (!Auth::check()) {
            return response()->json([
                'valid' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $voucher = Voucher::where('code', strtoupper(trim($request->code)))->first();

        if (!$voucher) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode voucher tidak ditemukan.',
            ]);
        }

        if (!$voucher->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => "Voucher {$voucher->status_label}.",
            ]);
        }

        // FIX: Gunakan Auth::id() daripada auth()->id()
        if (!$voucher->isUsableByUser(Auth::id())) {
            return response()->json([
                'valid' => false,
                'message' => 'Anda sudah mencapai batas penggunaan voucher ini.',
            ]);
        }

        if ((float) $request->subtotal < (float) $voucher->min_purchase) {
            $min = number_format((float) $voucher->min_purchase, 0, ',', '.');
            return response()->json([
                'valid' => false,
                'message' => "Minimum pembelian Rp {$min}.",
            ]);
        }

        $discount = $voucher->calculateDiscount((float) $request->subtotal);

        return response()->json([
            'valid' => true,
            'code' => $voucher->code,
            'type' => $voucher->type,
            'discount' => $discount,
            'formatted_discount' => 'Rp ' . number_format($discount, 0, ',', '.'),
            'message' => "Voucher valid! Diskon {$voucher->type_label}: Rp " . number_format($discount, 0, ',', '.'),
        ]);
    }
}