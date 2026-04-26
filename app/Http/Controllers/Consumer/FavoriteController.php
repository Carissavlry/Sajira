<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\MerchantProfile;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())
            ->with(['merchant' => function ($q) {
                $q->withCount(['products' => fn($q) => $q->active()]);
            }])
            ->latest()
            ->get();

        return view('consumer.favorites.index', compact('favorites'));
    }

    public function toggle(MerchantProfile $merchant)
    {
        $userId = auth()->id();

        $existing = Favorite::where('user_id', $userId)
            ->where('merchant_profile_id', $merchant->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('info', 'Merchant dihapus dari favorit.');
        }

        Favorite::create([
            'user_id'             => $userId,
            'merchant_profile_id' => $merchant->id,
        ]);

        return back()->with('success', 'Merchant ditambahkan ke favorit!');
    }
}