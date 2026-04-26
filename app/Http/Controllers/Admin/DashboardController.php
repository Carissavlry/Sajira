<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ── Rentang Waktu ─────────────────────────────────────────
        $range     = $request->get('range', '7');
        $dateFrom  = null;
        $dateTo    = now()->endOfDay();

        switch ($range) {
            case '30':
                $dateFrom = now()->subDays(29)->startOfDay();
                $chartDays = 30;
                break;
            case 'month':
                $dateFrom = now()->startOfMonth()->startOfDay();
                $dateTo   = now()->endOfMonth()->endOfDay();
                $chartDays = now()->daysInMonth;
                break;
            case 'custom':
                $dateFrom  = $request->date_from
                    ? Carbon::parse($request->date_from)->startOfDay()
                    : now()->subDays(6)->startOfDay();
                $dateTo    = $request->date_to
                    ? Carbon::parse($request->date_to)->endOfDay()
                    : now()->endOfDay();
                $chartDays = $dateFrom->diffInDays($dateTo) + 1;
                break;
            default: // 7
                $dateFrom  = now()->subDays(6)->startOfDay();
                $chartDays = 7;
                break;
        }

        // ── Stats Utama ───────────────────────────────────────────
        $stats = [
            'total_merchants'        => MerchantProfile::where('status', 'approved')->count(),
            'total_consumers'        => User::where('role', 'consumer')->count(),
            'pending_merchants'      => MerchantProfile::where('status', 'pending')->count(),
            'total_orders_today'     => Order::whereDate('created_at', today())->count(),
            'total_orders_this_week' => Order::whereBetween('created_at', [
                                            now()->startOfWeek(), now()->endOfWeek()
                                        ])->count(),
            'revenue_today'          => Order::whereDate('created_at', today())
                                            ->where('status', '!=', 'cancelled')
                                            ->sum('admin_fee'),
            'revenue_this_month'     => Order::whereMonth('created_at', now()->month)
                                            ->whereYear('created_at', now()->year)
                                            ->where('status', '!=', 'cancelled')
                                            ->sum('admin_fee'),
            // Dalam rentang yang dipilih
            'orders_in_range'        => Order::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'revenue_in_range'       => Order::whereBetween('created_at', [$dateFrom, $dateTo])
                                            ->where('status', '!=', 'cancelled')
                                            ->sum('admin_fee'),
            'completed_in_range'     => Order::whereBetween('created_at', [$dateFrom, $dateTo])
                                            ->where('status', 'completed')
                                            ->count(),
            'cancelled_in_range'     => Order::whereBetween('created_at', [$dateFrom, $dateTo])
                                            ->where('status', 'cancelled')
                                            ->count(),
        ];

        // ── Grafik Transaksi (sesuai rentang) ─────────────────────
        $days = min($chartDays, 30);
        $transactionChart = collect(range($days - 1, 0))->map(function ($daysAgo) use ($dateFrom, $dateTo, $days) {
            $date = $days <= 1
                ? $dateTo->copy()
                : $dateFrom->copy()->addDays($days - 1 - $daysAgo);
            return [
                'date'    => $date->locale('id')->isoFormat('D MMM'),
                'orders'  => Order::whereDate('created_at', $date->toDateString())->count(),
                'revenue' => (float) Order::whereDate('created_at', $date->toDateString())
                                ->where('status', 'completed')
                                ->sum('total_price'),
            ];
        });

        // ── Status Chart ──────────────────────────────────────────
        $statusChart = Order::whereBetween('created_at', [$dateFrom, $dateTo])
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // ── Top 5 Merchant ────────────────────────────────────────
        $topMerchants = DB::table('orders')
            ->join('merchant_profiles', 'orders.merch_pr_id', '=', 'merchant_profiles.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$dateFrom, $dateTo])
            ->select(
                'merchant_profiles.store_name',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(orders.total_price) as total_revenue')
            )
            ->groupBy('merchant_profiles.id', 'merchant_profiles.store_name')
            ->orderByDesc('total_orders')
            ->limit(5)
            ->get();

        // ── Pesanan Terbaru ───────────────────────────────────────
        $recentOrders = Order::with(['consumer', 'merchant'])
            ->latest()
            ->take(5)
            ->get();

        // ── Revenue Breakdown per Merchant (top 5) ────────────────
        $revenueBreakdown = DB::table('orders')
            ->join('merchant_profiles', 'orders.merch_pr_id', '=', 'merchant_profiles.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$dateFrom, $dateTo])
            ->select(
                'merchant_profiles.store_name',
                DB::raw('SUM(orders.total_price) as total_revenue'),
                DB::raw('COUNT(*) as total_orders')
            )
            ->groupBy('merchant_profiles.id', 'merchant_profiles.store_name')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        // ── Konversi Order ────────────────────────────────────────
        $totalInRange    = max($stats['orders_in_range'], 1);
        $conversionRate  = round($stats['completed_in_range'] / $totalInRange * 100, 1);
        $cancellationRate = round($stats['cancelled_in_range'] / $totalInRange * 100, 1);

        return view('admin.dashboard', compact(
            'stats', 'recentOrders',
            'transactionChart', 'statusChart',
            'topMerchants', 'revenueBreakdown',
            'range', 'dateFrom', 'dateTo',
            'conversionRate', 'cancellationRate'
        ));
    }
}