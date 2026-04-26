<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;

class BrowseController extends Controller
{
    public function index(Request $request)
    {
        // ── Ambil lokasi: prioritas session dari Home → alamat aktif ──
        $activeAddress = auth()->user()
            ->addresses()
            ->where('is_default', true)
            ->first()
            ?? auth()->user()->addresses()->first();

        $userLat = session('consumer_lat') ?? $activeAddress?->latitude;
        $userLng = session('consumer_lng') ?? $activeAddress?->longitude;

        // Ikuti radius dari Home slider (session), fallback 10km
        $radius = (float) session('search_radius', 5);

        // ── Ambil merchant dalam radius ──────────────────────────────
        $nearbyMerchantIds = [];

        if ($userLat && $userLng) {
            $nearbyMerchantIds = MerchantProfile::where('status', 'approved')
                ->get()
                ->filter(fn($m) => $m->distanceTo($userLat, $userLng) <= $radius)
                ->pluck('id')
                ->toArray();
        }

        // ── Query produk ─────────────────────────────────────────────
        $query = Product::active()
            ->with(['merchant', 'category']);

        if ($userLat && $userLng) {
            $query->whereIn('merch_id', $nearbyMerchantIds);
        } else {
            $query->whereHas('merchant', fn($q) => $q->where('status', 'approved'));
        }

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('merchant', fn($m) => $m->where('store_name', 'like', "%{$search}%"));
            });
        }

        // Filter kategori
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter pickup
        if ($request->pickup === 'takeaway') {
            $query->where('pickup_mtd', 'takeaway');
        } elseif ($request->pickup === 'delivery') {
            $query->where('pickup_mtd', 'delivery');
        } elseif (!$request->pickup) {
            $query->where('pickup_mtd', 'both');
        }

        // Filter harga
        if ($request->min_price) {
            $query->where('disc_price', '>=', $request->min_price);
        }
        if ($request->max_price) {
            $query->where('disc_price', '<=', $request->max_price);
        }

        // Sorting
        match ($request->sort ?? 'nearest') {
            'price_asc'  => $query->orderBy('disc_price', 'asc'),
            'price_desc' => $query->orderBy('disc_price', 'desc'),
            'discount'   => $query->orderByRaw('(ori_price - disc_price) / ori_price DESC'),
            'latest'     => $query->latest(),
            default      => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        // ── Inject jarak ke setiap produk ────────────────────────────
        if ($userLat && $userLng) {
            $products->getCollection()->transform(function ($product) use ($userLat, $userLng) {
                $m = $product->merchant;
                $product->distance = ($m && $m->latitude && $m->longitude)
                    ? round($m->distanceTo($userLat, $userLng), 1)
                    : null;
                return $product;
            });

            // Sort by nearest
            if (($request->sort ?? 'nearest') === 'nearest') {
                $sorted = $products->getCollection()
                    ->sortBy(fn($p) => $p->distance ?? 9999)
                    ->values();
                $products->setCollection($sorted);
            }
        }

        // ── Kategori untuk filter chip ────────────────────────────────
        $categories = Category::withCount(['products' => function ($q) use ($nearbyMerchantIds, $userLat) {
            $q->active();
            if ($userLat) {
                $q->whereIn('merch_id', $nearbyMerchantIds);
            } else {
                $q->whereHas('merchant', fn($m) => $m->where('status', 'approved'));
            }
        }])->get();

        $hasLocation = $userLat && $userLng;

        return view('consumer.browse', compact(
            'products', 'categories', 'userLat', 'userLng', 'radius', 'hasLocation'
        ));
    }
}
