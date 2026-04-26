<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan — {{ $merchant->store_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; font-size: 11px; color: #1f2937; background: #fff; }

        /* Header */
        .header { background: #16a34a; color: #fff; padding: 20px 24px; margin-bottom: 20px; border-radius: 6px; }
        .header h1 { font-size: 18px; font-weight: 700; margin-bottom: 2px; }
        .header p { font-size: 11px; opacity: 0.85; }
        .header-right { float: right; text-align: right; }
        .clearfix::after { content: ''; display: table; clear: both; }

        /* Stats */
        .stats { display: table; width: 100%; margin-bottom: 18px; border-collapse: separate; border-spacing: 8px; }
        .stat-box { display: table-cell; width: 25%; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; text-align: center; }
        .stat-box .num { font-size: 20px; font-weight: 700; color: #16a34a; }
        .stat-box.red .num { color: #ef4444; }
        .stat-box.blue .num { color: #3b82f6; }
        .stat-box.purple .num { color: #8b5cf6; }
        .stat-box .label { font-size: 10px; color: #6b7280; margin-top: 2px; }

        /* Table */
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        thead tr { background: #f3f4f6; }
        thead th { padding: 8px 10px; text-align: left; font-weight: 700; color: #374151; border-bottom: 2px solid #e5e7eb; font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; }
        tbody tr { border-bottom: 1px solid #f3f4f6; }
        tbody tr:nth-child(even) { background: #fafafa; }
        tbody td { padding: 7px 10px; color: #374151; }

        /* Status badges */
        .badge { display: inline-block; padding: 2px 7px; border-radius: 20px; font-size: 9px; font-weight: 700; }
        .badge-green  { background: #dcfce7; color: #15803d; }
        .badge-yellow { background: #fef9c3; color: #a16207; }
        .badge-blue   { background: #dbeafe; color: #1d4ed8; }
        .badge-purple { background: #ede9fe; color: #7c3aed; }
        .badge-orange { background: #ffedd5; color: #c2410c; }
        .badge-red    { background: #fee2e2; color: #dc2626; }
        .badge-gray   { background: #f3f4f6; color: #4b5563; }

        /* Footer */
        .footer { margin-top: 20px; padding-top: 12px; border-top: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-size: 9px; }
        .text-right { text-align: right; }
        .text-green { color: #16a34a; font-weight: 700; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header clearfix">
        <div class="header-right">
            <div style="font-size:11px; opacity:0.9;">Dicetak: {{ now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB</div>
            <div style="font-size:11px; opacity:0.9; margin-top:2px;">Total: {{ $stats['total'] }} pesanan</div>
        </div>
        <h1>Laporan Pesanan — {{ $merchant->store_name }}</h1>
        <p>{{ $merchant->address ?? '' }} &nbsp;|&nbsp; Sajira Platform</p>
    </div>

    {{-- Stats --}}
    <table class="stats">
        <tr>
            <td class="stat-box">
                <div class="num">{{ $stats['total'] }}</div>
                <div class="label">Total Pesanan</div>
            </td>
            <td class="stat-box">
                <div class="num">{{ $stats['completed'] }}</div>
                <div class="label">Selesai</div>
            </td>
            <td class="stat-box red">
                <div class="num">{{ $stats['cancelled'] }}</div>
                <div class="label">Dibatalkan</div>
            </td>
            <td class="stat-box purple">
                <div class="num" style="font-size:14px;">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
                <div class="label">Total Pendapatan</div>
            </td>
        </tr>
    </table>

    {{-- Tabel Pesanan --}}
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No. Order</th>
                <th>Tanggal</th>
                <th>Consumer</th>
                <th>Pengiriman</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $i => $order)
            @php
                $badgeClass = match($order->status) {
                    'completed'  => 'badge-green',
                    'pending'    => 'badge-yellow',
                    'paid'       => 'badge-blue',
                    'processing' => 'badge-purple',
                    'shipped'    => 'badge-orange',
                    'cancelled'  => 'badge-red',
                    default      => 'badge-gray',
                };
                $statusLabel = match($order->status) {
                    'pending'    => 'Menunggu',
                    'paid'       => 'Dibayar',
                    'processing' => 'Diproses',
                    'shipped'    => 'Dikirim',
                    'completed'  => 'Selesai',
                    'cancelled'  => 'Dibatalkan',
                    default      => $order->status,
                };
                $delivLabel = $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away';
                $payLabel = match($order->pay_mtd) {
                    'transfer'       => 'Transfer',
                    'cod'            => 'COD',
                    'bayar_ditempat' => 'Bayar di Tempat',
                    default          => $order->pay_mtd,
                };
            @endphp
            <tr>
                <td style="color:#9ca3af;">{{ $i + 1 }}</td>
                <td style="font-family:monospace; font-size:9px;">{{ $order->order_number }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}<br><span style="color:#9ca3af;">{{ $order->created_at->format('H:i') }}</span></td>
                <td>{{ $order->consumer->name ?? '-' }}</td>
                <td>{{ $delivLabel }}</td>
                <td>{{ $payLabel }}</td>
                <td><span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                <td class="text-right text-green">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center; padding: 20px; color:#9ca3af;">Belum ada pesanan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Laporan ini digenerate otomatis oleh Sajira Platform &nbsp;·&nbsp; {{ $merchant->store_name }} &nbsp;·&nbsp; {{ now()->format('d/m/Y H:i') }} WIB
    </div>

</body>
</html>
