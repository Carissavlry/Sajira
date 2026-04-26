<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function orders(Request $request)
    {
        $merchant = auth()->user()->merchantProfile;
        $format   = $request->get('format', 'csv'); // default csv

        $orders = Order::where('merch_pr_id', $merchant->id)
            ->with(['consumer', 'items'])
            ->latest()
            ->get();

        if ($format === 'pdf') {
            return $this->exportPdf($merchant, $orders);
        }

        return $this->exportCsv($merchant, $orders);
    }

    private function exportCsv($merchant, $orders)
    {
        $filename = 'laporan-' . \Illuminate\Support\Str::slug($merchant->store_name) . '-' . now()->format('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($file, [
                'No. Order', 'Tanggal', 'Consumer',
                'Metode Kirim', 'Metode Bayar',
                'Status', 'Total (Rp)',
            ]);

            foreach ($orders as $order) {
                $statusLabel = match($order->status) {
                    'pending'    => 'Menunggu',
                    'paid'       => 'Dibayar',
                    'processing' => 'Diproses',
                    'shipped'    => 'Dikirim',
                    'completed'  => 'Selesai',
                    'cancelled'  => 'Dibatalkan',
                    default      => $order->status,
                };

                fputcsv($file, [
                    $order->order_number,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->consumer->name ?? '-',
                    $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away',
                    match($order->pay_mtd) {
                        'transfer'       => 'Transfer Bank',
                        'cod'            => 'COD',
                        'bayar_ditempat' => 'Bayar di Tempat',
                        default          => $order->pay_mtd,
                    },
                    $statusLabel,
                    number_format($order->total_price, 0, ',', '.'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPdf($merchant, $orders)
    {
        $stats = [
            'total'     => $orders->count(),
            'completed' => $orders->where('status', 'completed')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
            'revenue'   => $orders->where('status', 'completed')->sum('total_price'),
        ];

        $pdf = Pdf::loadView('merchant.exports.pdf', compact('merchant', 'orders', 'stats'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'defaultFont'    => 'sans-serif',
                'isRemoteEnabled'=> false,
                'isHtml5ParserEnabled' => true,
            ]);

        $filename = 'laporan-' . now()->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}
