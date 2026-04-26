<?php
namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $merchant = auth()->user()->merchantProfile;
        $mid      = $merchant->id;

        // ── Periode Filter ────────────────────────────────────
        $period    = $request->get('period', '7d');
        $dateFrom  = $request->get('date_from');
        $dateTo    = $request->get('date_to');

        [$startDate, $endDate, $periodLabel] = $this->resolvePeriod($period, $dateFrom, $dateTo);

        // ── Stats Utama (selalu all-time) ─────────────────────
        $stats = [
            'orders_today'    => Order::where('merch_pr_id', $mid)->whereDate('created_at', today())->count(),
            'orders_pending'  => Order::where('merch_pr_id', $mid)->whereIn('status', ['pending','paid','processing','shipped'])->count(),
            'revenue_today'   => Order::where('merch_pr_id', $mid)->whereDate('created_at', today())->where('status','completed')->sum('merchant_earning'),
            'total_products'  => $merchant->products()->active()->count(),
            'revenue_total'   => Order::where('merch_pr_id', $mid)->where('status','completed')->sum('merchant_earning'),
            'orders_total'    => Order::where('merch_pr_id', $mid)->where('status','completed')->count(),
            'orders_cancel'   => Order::where('merch_pr_id', $mid)->where('status','cancelled')->count(),
            'avg_rating'      => round(Review::where('merchant_profile_id', $mid)->avg('rating') ?? 0, 1),
            'total_reviews'   => Review::where('merchant_profile_id', $mid)->count(),
        ];

        $totalOrders = Order::where('merch_pr_id', $mid)->count();
        $stats['conversion_rate'] = $totalOrders > 0
            ? round(($stats['orders_total'] / $totalOrders) * 100, 1) : 0;

        // ── Stats Periode ─────────────────────────────────────
        $periodStats = [
            'revenue'  => (float) Order::where('merch_pr_id', $mid)->whereBetween('created_at', [$startDate, $endDate])->where('status','completed')->sum('merchant_earning'),
            'orders'   => Order::where('merch_pr_id', $mid)->whereBetween('created_at', [$startDate, $endDate])->whereNotIn('status',['cancelled'])->count(),
            'completed'=> Order::where('merch_pr_id', $mid)->whereBetween('created_at', [$startDate, $endDate])->where('status','completed')->count(),
            'cancelled'=> Order::where('merch_pr_id', $mid)->whereBetween('created_at', [$startDate, $endDate])->where('status','cancelled')->count(),
        ];
        $periodStats['cancel_rate'] = $periodStats['orders'] > 0
            ? round(($periodStats['cancelled'] / $periodStats['orders']) * 100, 1) : 0;

        // ── Grafik Pendapatan (sesuai periode) ────────────────
        $revenueChart = $this->buildRevenueChart($mid, $startDate, $endDate, $period);

        // ── Grafik Status ─────────────────────────────────────
        $statusChart = Order::where('merch_pr_id', $mid)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // ── Top 5 Produk (periode) ────────────────────────────
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.merch_pr_id', $mid)
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select('order_items.prod_name', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->groupBy('order_items.prod_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // ── Pesanan Terbaru (always latest) ───────────────────
        $recentOrders = Order::where('merch_pr_id', $mid)
            ->with(['consumer', 'items'])
            ->latest()->take(5)->get();

        // ── AJAX response ─────────────────────────────────────
        if ($request->ajax()) {
            return response()->json([
                'periodStats'  => $periodStats,
                'revenueChart' => $revenueChart,
                'statusChart'  => $statusChart,
                'topProducts'  => $topProducts,
                'periodLabel'  => $periodLabel,
            ]);
        }

        return view('merchant.dashboard', compact(
            'stats', 'recentOrders', 'merchant',
            'revenueChart', 'statusChart', 'topProducts',
            'periodStats', 'periodLabel', 'period',
            'dateFrom', 'dateTo'
        ));
    }

    private function resolvePeriod(string $period, ?string $dateFrom, ?string $dateTo): array
    {
        $now = now();
        return match($period) {
            '7d'     => [$now->copy()->subDays(6)->startOfDay(),   $now->copy()->endOfDay(),          '7 Hari Terakhir'],
            '30d'    => [$now->copy()->subDays(29)->startOfDay(),  $now->copy()->endOfDay(),          '30 Hari Terakhir'],
            'month'  => [$now->copy()->startOfMonth(),            $now->copy()->endOfMonth(),         'Bulan Ini (' . $now->format('M Y') . ')'],
            'last_month' => [
                $now->copy()->subMonth()->startOfMonth(),
                $now->copy()->subMonth()->endOfMonth(),
                'Bulan Lalu (' . $now->copy()->subMonth()->format('M Y') . ')'
            ],
            'year'   => [$now->copy()->startOfYear(),             $now->copy()->endOfYear(),          'Tahun Ini (' . $now->format('Y') . ')'],
            'custom' => [
                Carbon::parse($dateFrom)->startOfDay(),
                Carbon::parse($dateTo)->endOfDay(),
                'Kustom: ' . Carbon::parse($dateFrom)->format('d M') . ' – ' . Carbon::parse($dateTo)->format('d M Y')
            ],
            default  => [$now->copy()->subDays(6)->startOfDay(),   $now->copy()->endOfDay(),          '7 Hari Terakhir'],
        };
    }

    private function buildRevenueChart($mid, $startDate, $endDate, string $period): array
    {
        $days = $startDate->diffInDays($endDate) + 1;

        // Kalau > 60 hari → group per minggu
        if ($days > 60) {
            $result = [];
            $cursor = $startDate->copy()->startOfWeek();
            while ($cursor->lte($endDate)) {
                $weekEnd = $cursor->copy()->endOfWeek()->min($endDate);
                $result[] = [
                    'date'    => $cursor->format('d M'),
                    'revenue' => (float) Order::where('merch_pr_id', $mid)->whereBetween('created_at', [$cursor, $weekEnd])->where('status','completed')->sum('merchant_earning'),
                    'orders'  => Order::where('merch_pr_id', $mid)->whereBetween('created_at', [$cursor, $weekEnd])->whereNotIn('status',['cancelled'])->count(),
                ];
                $cursor->addWeek();
            }
            return $result;
        }

        // Default → per hari
        $result = [];
        $cursor = $startDate->copy();
        while ($cursor->lte($endDate)) {
            $result[] = [
                'date'    => $cursor->format('d M'),
                'revenue' => (float) Order::where('merch_pr_id', $mid)->whereDate('created_at', $cursor->toDateString())->where('status','completed')->sum('merchant_earning'),
                'orders'  => Order::where('merch_pr_id', $mid)->whereDate('created_at', $cursor->toDateString())->whereNotIn('status',['cancelled'])->count(),
            ];
            $cursor->addDay();
        }
        return $result;
    }
}