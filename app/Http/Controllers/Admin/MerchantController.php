<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MerchantController extends Controller
{
    public function index()
    {
        $category  = request('category', 'all');
        $search    = request('search', '');
        $baseQuery = MerchantProfile::with('user');
        if ($category !== 'all') {
            $baseQuery->where('business_category', $category);
        }
        if ($search) {
            $baseQuery->where(function($q) use ($search) {
                $q->where('store_name', 'like', '%' . $search . '%')
                ->orWhereHas('user', function($q2) use ($search) {
                    $q2->where('name', 'like', '%' . $search . '%');
                });
            });
        }

        $pending   = (clone $baseQuery)->where('status', 'pending')->latest()
                ->paginate(10, ['*'], 'pending_page')->withQueryString();
        $approved  = (clone $baseQuery)->where('status', 'approved')->latest()
                        ->paginate(10, ['*'], 'approved_page')->withQueryString();
        $rejected  = (clone $baseQuery)->where('status', 'rejected')->latest()
                        ->paginate(10, ['*'], 'rejected_page')->withQueryString();
        $suspended = (clone $baseQuery)->where('status', 'suspended')->latest()
                        ->paginate(10, ['*'], 'suspended_page')->withQueryString();

        return view('admin.merchants.index', compact(
            'pending', 'approved', 'rejected', 'suspended', 'category', 'search'
        ));
    }

    public function show(MerchantProfile $merchant)
    {
        $merchant->load(['user', 'products']);

        $stats = [
            'total_orders'     => Order::where('merch_pr_id', $merchant->id)->count(),
            'completed_orders' => Order::where('merch_pr_id', $merchant->id)->where('status', 'completed')->count(),
            'cancelled_orders' => Order::where('merch_pr_id', $merchant->id)->where('status', 'cancelled')->count(),
            'total_revenue'    => Order::where('merch_pr_id', $merchant->id)->where('status', 'completed')->sum('total_price'),
            'total_products'   => $merchant->products->count(),
            'active_products'  => $merchant->products->where('is_active', true)->count(),
        ];

        $recentOrders = Order::where('merch_pr_id', $merchant->id)
            ->with('consumer')
            ->latest()
            ->take(5)
            ->get();

        $reviews = Review::where('merchant_profile_id', $merchant->id)
            ->with('consumer')
            ->latest()
            ->take(5)
            ->get();

        $avgRating = Review::where('merchant_profile_id', $merchant->id)->avg('rating');

        $ratingDistribution = Review::where('merchant_profile_id', $merchant->id)
            ->select('rating', DB::raw('count(*) as total'))
            ->groupBy('rating')
            ->pluck('total', 'rating');

        return view('admin.merchants.show', compact(
            'merchant', 'stats', 'recentOrders', 'reviews', 'avgRating', 'ratingDistribution'
        ));
    }

    public function approve(MerchantProfile $merchant)
    {
        $merchant->update([
            'status'           => 'approved',
            'rejection_reason' => null,
        ]);

        return back()->with('success', "{$merchant->store_name} berhasil disetujui.");
    }

    public function reject(Request $request, MerchantProfile $merchant)
    {
        $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $merchant->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "{$merchant->store_name} telah ditolak.");
    }

    public function suspend(Request $request, MerchantProfile $merchant)
    {
        $request->validate([
            'suspension_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'suspension_reason.required' => 'Alasan suspend wajib diisi.',
            'suspension_reason.min'      => 'Alasan minimal 5 karakter.',
        ]);

        $merchant->update([
            'status'           => 'suspended',
            'rejection_reason' => $request->suspension_reason,
        ]);

        return back()->with('suspended', "Toko {$merchant->store_name} berhasil disuspend.");
    }

    public function unsuspend(MerchantProfile $merchant)
    {
        $merchant->update([
            'status'           => 'approved',
            'rejection_reason' => null,
        ]);

        return back()->with('success', "Toko {$merchant->store_name} berhasil diaktifkan kembali.");
    }

    public function exportCsv(): StreamedResponse
    {
        $merchants = MerchantProfile::with('user')
            ->latest()
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="data-merchant-' . now()->format('Ymd-His') . '.csv"',
        ];

        $callback = function () use ($merchants) {
            $handle = fopen('php://output', 'w');

            // Header kolom
            fputcsv($handle, [
                'No', 'Nama Toko', 'Pemilik', 'Email', 'No. HP',
                'Kategori', 'Alamat', 'Status',
                'Total Pesanan', 'Pesanan Selesai', 'Total Revenue',
                'Total Produk', 'Tanggal Daftar'
            ]);

            foreach ($merchants as $i => $m) {
                $totalOrders     = Order::where('merch_pr_id', $m->id)->count();
                $completedOrders = Order::where('merch_pr_id', $m->id)->where('status', 'completed')->count();
                $totalRevenue    = Order::where('merch_pr_id', $m->id)->where('status', 'completed')->sum('total_price');
                $totalProducts   = $m->products()->count();

                fputcsv($handle, [
                    $i + 1,
                    $m->store_name,
                    $m->user->name ?? '-',
                    $m->user->email ?? '-',
                    $m->user->phone ?? '-',
                    $m->business_category ?? '-',
                    $m->address ?? '-',
                    $m->status,
                    $totalOrders,
                    $completedOrders,
                    $totalRevenue,
                    $totalProducts,
                    $m->created_at->format('d/m/Y'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}