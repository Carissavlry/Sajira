<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $merchant = auth()->user()->merchantProfile;

        $query = Review::where('merchant_profile_id', $merchant->id)
            ->with(['consumer', 'order']);

        // Filter rating
        if (request('rating') && request('rating') !== 'all') {
            $query->where('rating', request('rating'));
        }

        // Filter replied/unreplied
        if (request('filter') === 'replied') {
            $query->whereNotNull('merchant_reply');
        } elseif (request('filter') === 'unreplied') {
            $query->whereNull('merchant_reply');
        }

        $reviews = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'     => Review::where('merchant_profile_id', $merchant->id)->count(),
            'avg'       => round(Review::where('merchant_profile_id', $merchant->id)->avg('rating'), 1),
            'replied'   => Review::where('merchant_profile_id', $merchant->id)->whereNotNull('merchant_reply')->count(),
            'unreplied' => Review::where('merchant_profile_id', $merchant->id)->whereNull('merchant_reply')->count(),
            'stars'     => [],
        ];

        // Distribusi bintang
        for ($i = 5; $i >= 1; $i--) {
            $stats['stars'][$i] = Review::where('merchant_profile_id', $merchant->id)
                ->where('rating', $i)->count();
        }

        return view('merchant.reviews.index', compact('reviews', 'stats'));
    }

    public function reply(Request $request, Review $review)
    {
        $merchant = auth()->user()->merchantProfile;

        if ($review->merchant_profile_id !== $merchant->id) {
            abort(403);
        }

        $request->validate([
            'merchant_reply' => ['required', 'string', 'max:500'],
        ]);

        $review->update(['merchant_reply' => $request->merchant_reply]);

        return back()->with('success', 'Balasan berhasil disimpan.');
    }

    public function deleteReply(Review $review)
    {
        $merchant = auth()->user()->merchantProfile;

        if ($review->merchant_profile_id !== $merchant->id) {
            abort(403);
        }

        $review->update(['merchant_reply' => null]);

        return back()->with('success', 'Balasan berhasil dihapus.');
    }
}