<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function check(Request $request)
    {
        $request->validate([
            'code'        => 'required|string',
            'merchant_id' => 'required',
            'total'       => 'required|numeric',
        ]);

        $voucher = Voucher::where('code', strtoupper($request->code))->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak ditemukan.']);
        }

        if (!$voucher->isValid((float) $request->total, (int) $request->merchant_id)) {
            // Cek alasan spesifik
            if (!$voucher->is_active) {
                return response()->json(['valid' => false, 'message' => 'Voucher tidak aktif.']);
            }
            if ($voucher->merch_pr_id != $request->merchant_id) {
                return response()->json(['valid' => false, 'message' => 'Voucher tidak berlaku untuk merchant ini.']);
            }
            if ($voucher->used_count >= $voucher->max_uses) {
                return response()->json(['valid' => false, 'message' => 'Kuota voucher sudah habis.']);
            }
            if ($request->total < $voucher->min_order) {
                return response()->json(['valid' => false, 'message' => 'Minimum order Rp ' . number_format($voucher->min_order, 0, ',', '.') . ' untuk pakai voucher ini.']);
            }
            if ($voucher->valid_from && now()->lt($voucher->valid_from)) {
                return response()->json(['valid' => false, 'message' => 'Voucher belum berlaku.']);
            }
            if ($voucher->valid_until && now()->gt($voucher->valid_until)) {
                return response()->json(['valid' => false, 'message' => 'Voucher sudah kadaluarsa.']);
            }
            return response()->json(['valid' => false, 'message' => 'Voucher tidak valid.']);
        }

        $discount = $voucher->calculateDiscount((float) $request->total);

        return response()->json([
            'valid'    => true,
            'discount' => $discount,
            'message'  => 'Voucher berhasil dipakai! Hemat Rp ' . number_format($discount, 0, ',', '.'),
        ]);
    }
}