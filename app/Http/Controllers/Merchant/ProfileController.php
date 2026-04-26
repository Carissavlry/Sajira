<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $merchant = auth()->user()->merchantProfile;
        return view('merchant.profile.edit', compact('merchant'));
    }

    public function update(Request $request)
    {
        $merchant = auth()->user()->merchantProfile;

        $request->merge([
            'open_time' => $this->normalizeTime($request->input('open_time')),
            'close_time' => $this->normalizeTime($request->input('close_time')),
        ]);

        $request->validate([
            'store_name'      => ['required', 'string', 'max:150'],
            'address'         => ['required', 'string'],
            'description'     => ['nullable', 'string', 'max:500'],
            'latitude'        => ['required', 'numeric', 'between:-90,90'],
            'longitude'       => ['required', 'numeric', 'between:-180,180'],
            'open_time'       => ['nullable', 'date_format:H:i'],
            'close_time'      => ['nullable', 'date_format:H:i'],
            'delivery_radius' => ['nullable', 'integer', 'min:1', 'max:20'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('merchants/photos', 'public');
        }

        $merchant->update($data);

        return back()->with('success', 'Profil toko berhasil diperbarui.');
    }

    private function normalizeTime(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        return preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $value)
            ? substr($value, 0, 5)
            : $value;
    }
}
