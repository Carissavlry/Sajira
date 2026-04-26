<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OnboardingController extends Controller
{
    public function index()
    {
        if (auth()->user()->merchantProfile) {
            return redirect()->route('merchant.pending');
        }
        return view('merchant.onboarding');
    }

    public function store(Request $request)
    {
        $request->merge([
            'open_time' => $this->normalizeTime($request->input('open_time')),
            'close_time' => $this->normalizeTime($request->input('close_time')),
        ]);

        $request->validate([
            'store_name'        => ['required', 'string', 'max:150'],
            'business_category' => ['required', 'in:fnb,grocery'],
            'address'           => ['required', 'string'],
            'address_detail'    => ['nullable', 'string', 'max:255'],
            'description'       => ['nullable', 'string', 'max:500'],
            'latitude'          => ['required', 'numeric', 'between:-90,90'],
            'longitude'         => ['required', 'numeric', 'between:-180,180'],
            'open_time'         => ['nullable', 'date_format:H:i'],
            'close_time'        => ['nullable', 'date_format:H:i'],
            'delivery_radius'   => ['nullable', 'integer', 'min:1', 'max:20'],
            'photo'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'siup_nib'          => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $data = $request->only([
            'store_name', 'business_category', 'address', 'address_detail',
            'description', 'latitude', 'longitude',
            'open_time', 'close_time', 'delivery_radius',
        ]);

        $data['user_id']         = auth()->id();
        $data['status']          = 'pending';
        $data['delivery_radius'] = $request->delivery_radius ?? 5;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('merchants/photos', 'public');
        }

        if ($request->hasFile('siup_nib')) {
            $data['siup_nib'] = $request->file('siup_nib')
                ->store('merchants/documents', 'public');
        }

        auth()->user()->merchantProfile()->create($data);

        return redirect()->route('merchant.pending')
            ->with('success', 'Profil toko berhasil dikirim! Menunggu verifikasi admin.');
    }

    public function pending()
    {
        $profile = auth()->user()->merchantProfile;

        if (!$profile) {
            return redirect()->route('merchant.onboarding');
        }

        if ($profile->isApproved()) {
            return redirect()->route('merchant.dashboard');
        }

        return view('merchant.pending', compact('profile'));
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
