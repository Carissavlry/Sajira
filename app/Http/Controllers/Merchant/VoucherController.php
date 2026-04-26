<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    private function merchantProfile()
    {
        return auth()->user()->merchantProfile;
    }

    public function index()
    {
        $vouchers = $this->merchantProfile()
            ->vouchers()
            ->latest()
            ->get();
        return view('merchant.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('merchant.vouchers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'         => ['required', 'string', 'max:30', 'unique:vouchers,code', 'regex:/^[A-Z0-9_-]+$/'],
            'description'  => ['nullable', 'string', 'max:255'],
            'type'         => ['required', 'in:percent,nominal'],
            'value'        => ['required', 'numeric', 'min:1'],
            'min_order'    => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:1'],
            'max_uses'     => ['required', 'integer', 'min:1'],
            'valid_from'   => ['nullable', 'date'],
            'valid_until'  => ['nullable', 'date', 'after_or_equal:valid_from'],
        ]);

        if ($request->type === 'percent' && $request->value > 100) {
            return back()->withInput()->withErrors(['value' => 'Persentase maksimal 100%.']);
        }

        $this->merchantProfile()->vouchers()->create([
            'code'         => strtoupper($request->code),
            'description'  => $request->description,
            'type'         => $request->type,
           'value'        => str_replace(['.', ','], ['', '.'], $request->value),
            'min_order'    => $request->min_order ?? 0,
            'max_discount' => $request->max_discount,
            'max_uses'     => $request->max_uses,
            'valid_from'   => $request->valid_from,
            'valid_until'  => $request->valid_until,
            'is_active'    => true,
        ]);

        return redirect()->route('merchant.vouchers.index')
            ->with('success', 'Voucher berhasil dibuat!');
    }

    public function edit(Voucher $voucher)
    {
        abort_if($voucher->merch_pr_id !== $this->merchantProfile()->id, 403);
        return view('merchant.vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        abort_if($voucher->merch_pr_id !== $this->merchantProfile()->id, 403);

        $request->validate([
            'description'  => ['nullable', 'string', 'max:255'],
            'type'         => ['required', 'in:percent,nominal'],
            'value'        => ['required', 'numeric', 'min:1'],
            'min_order'    => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:1'],
            'max_uses'     => ['required', 'integer', 'min:1'],
            'valid_from'   => ['nullable', 'date'],
            'valid_until'  => ['nullable', 'date', 'after_or_equal:valid_from'],
        ]);

        $voucher->update([
            'description'  => $request->description,
            'type'         => $request->type,
            'value'        => $request->value,
            'min_order'    => $request->min_order ?? 0,
            'max_discount' => $request->max_discount,
            'max_uses'     => $request->max_uses,
            'valid_from'   => $request->valid_from,
            'valid_until'  => $request->valid_until,
        ]);

        return redirect()->route('merchant.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui!');
    }

    public function destroy(Voucher $voucher)
    {
        abort_if($voucher->merch_pr_id !== $this->merchantProfile()->id, 403);
        $voucher->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }

    public function toggle(Voucher $voucher)
    {
        abort_if($voucher->merch_pr_id !== $this->merchantProfile()->id, 403);
        $voucher->update(['is_active' => !$voucher->is_active]);
        $status = $voucher->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Voucher berhasil {$status}.");
    }
}