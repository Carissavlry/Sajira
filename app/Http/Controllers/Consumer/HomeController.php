<?php
namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('consumer.home');
    }

    public function search(Request $request)
    {
        $request->validate([
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius'    => ['nullable', 'numeric', 'min:1', 'max:10'],
        ]);

        $lat    = (float) $request->latitude;
        $lng    = (float) $request->longitude;
        $radius = (float) ($request->radius ?? 5);

        $merchants = MerchantProfile::where('status', 'approved')
            ->withCount(['products' => fn($q) => $q->active()])
            ->having('products_count', '>', 0)
            ->get()
            ->map(function ($merchant) use ($lat, $lng) {
                $merchant->distance = round($merchant->distanceTo($lat, $lng), 1);
                return $merchant;
            })
            ->filter(fn($m) => $m->distance <= $radius)
            ->sortBy('distance')
            ->values();

        session([
            'consumer_lat'  => $lat,
            'consumer_lng'  => $lng,
            'search_radius' => $radius,
        ]);

        return view('consumer.home', compact('merchants', 'lat', 'lng', 'radius'));
    }

    public function allMerchantsMap()
    {
        $lat    = session('consumer_lat')  ? (float) session('consumer_lat')  : null;
        $lng    = session('consumer_lng')  ? (float) session('consumer_lng')  : null;
        $radius = null;

        $merchants = MerchantProfile::where('status', 'approved')
            ->withCount(['products' => fn($q) => $q->active()])
            ->having('products_count', '>', 0)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->get()
            ->map(function ($m) use ($lat, $lng) {
                $m->rating       = $m->reviews_avg_rating ? round($m->reviews_avg_rating, 1) : 0;
                $m->review_count = $m->reviews_count ?? 0;
                $m->distance     = ($lat && $lng) ? round($m->distanceTo($lat, $lng), 1) : null;
                return $m;
            })
            ->values();

        return view('consumer.home', compact('merchants', 'lat', 'lng', 'radius'));
    }
}