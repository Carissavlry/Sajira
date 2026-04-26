<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;

class MerchantController extends Controller
{
    public function show(MerchantProfile $merchant)
    {
        if (!$merchant->isApproved()) {
            abort(404);
        }

        $products = $merchant->products()
            ->active()
            ->with('category')
            ->latest()
            ->get();

        $reviews = $merchant->reviews()
            ->with('consumer')
            ->latest()
            ->get();

        $distance = null;
        if (session('consumer_lat') && session('consumer_lng')) {
            $distance = $merchant->distanceTo(
                session('consumer_lat'),
                session('consumer_lng')
            );
        }

        return view('consumer.merchants.show', compact('merchant', 'products', 'distance', 'reviews'));
    }
}