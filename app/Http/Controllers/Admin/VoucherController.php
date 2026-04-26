<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::with('merchant.user')
            ->latest()
            ->get();

        $stats = [
            'total'    => $vouchers->count(),
            'active'   => $vouchers->where('is_active', true)->count(),
            'inactive' => $vouchers->where('is_active', false)->count(),
            'expired'  => $vouchers->filter(fn($v) =>
                            $v->valid_until && $v->valid_until->isPast()
                          )->count(),
        ];

        return view('admin.vouchers.index', compact('vouchers', 'stats'));
    }
}