<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->addresses()->orderBy('is_default', 'desc')->get();
        return view('consumer.addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label'          => 'required|string|max:50',
            'full_address'   => 'required|string',
            'latitude'       => 'required|numeric',
            'longitude'      => 'required|numeric',
            'address_detail' => 'nullable|string|max:255',
        ]);

        $user    = auth()->user();
        $isFirst = $user->addresses()->count() === 0;

        if ($request->is_default || $isFirst) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'label'          => $request->label,
            'full_address'   => $request->full_address,
            'address_detail' => $request->address_detail,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'is_default'     => $request->boolean('is_default') || $isFirst,
        ]);

        return back()->with('success', 'Alamat berhasil ditambahkan!');
    }

    public function setDefault(UserAddress $address)
    {
        abort_if($address->user_id !== auth()->id(), 403);

        auth()->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Alamat utama diperbarui!');
    }

    public function destroy(UserAddress $address)
    {
        abort_if($address->user_id !== auth()->id(), 403);
        $address->delete();

        $first = auth()->user()->addresses()->first();
        if ($first) $first->update(['is_default' => true]);

        return back()->with('success', 'Alamat dihapus!');
    }

    public function reverseGeocode(Request $request)
    {
        $lat = $request->lat;
        $lng = $request->lng;

        $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$lat}&lon={$lng}&addressdetails=1";

        $response = @file_get_contents($url, false, stream_context_create([
            'http' => ['header' => "User-Agent: SajiraApp/1.0\r\nAccept-Language: id\r\n"]
        ]));

        if ($response) {
            $data = json_decode($response, true);
            return response()->json([
                'address' => $data['display_name'] ?? 'Alamat tidak ditemukan',
            ]);
        }

        return response()->json(['address' => 'Gagal mendapatkan alamat']);
    }
}