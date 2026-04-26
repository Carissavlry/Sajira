<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConsumerController extends Controller
{
    public function index()
    {
        $consumers = User::where('role', 'consumer')
            ->withCount('orders')
            ->latest()
            ->paginate(50);

        return view('admin.consumers.index', compact('consumers'));
    }

    public function show(User $user)
    {
        abort_if($user->role !== 'consumer', 404);
        $user->load('addresses');

        $orders = Order::where('consumer_id', $user->id)
            ->with(['merchant', 'items'])
            ->latest()
            ->paginate(10);

        $stats = [
            'total_orders'     => Order::where('consumer_id', $user->id)->count(),
            'completed_orders' => Order::where('consumer_id', $user->id)->where('status', 'completed')->count(),
            'total_spent'      => Order::where('consumer_id', $user->id)->where('status', 'completed')->sum('total_price'),
            'cancelled_orders' => Order::where('consumer_id', $user->id)->where('status', 'cancelled')->count(),
        ];

        return view('admin.consumers.show', compact('user', 'orders', 'stats'));
    }

    public function suspend(User $user, \Illuminate\Http\Request $request)
    {
        abort_if($user->role !== 'consumer', 404);

        if ($user->is_suspended) {
            // Aktifkan kembali — tidak perlu alasan
            $user->update([
                'is_suspended'      => false,
                'suspension_reason' => null,
            ]);
            return back()->with('success', "Akun {$user->name} berhasil diaktifkan kembali.");
        }

        // Suspend — wajib ada alasan
        $request->validate([
            'suspension_reason' => ['required', 'string', 'min:5', 'max:300'],
        ], [
            'suspension_reason.required' => 'Alasan suspend wajib diisi.',
            'suspension_reason.min'      => 'Alasan minimal 5 karakter.',
        ]);

        $user->update([
            'is_suspended'      => true,
            'suspension_reason' => $request->suspension_reason,
        ]);

        return back()->with('suspended', "Akun {$user->name} berhasil disuspend.");
    }

    public function exportCsv(): StreamedResponse
    {
        $consumers = User::where('role', 'consumer')
            ->withCount('orders')
            ->latest()
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="consumer-sajira-' . now()->format('Ymd') . '.csv"',
        ];

        return response()->stream(function () use ($consumers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Nama', 'Email', 'No. HP', 'Total Pesanan', 'Login Via', 'Bergabung', 'Status']);
            foreach ($consumers as $c) {
                fputcsv($handle, [
                    $c->name,
                    $c->email,
                    $c->phone ?? '-',
                    $c->orders_count,
                    $c->oauth_prov ?? 'Email',
                    $c->created_at->format('d/m/Y'),
                    $c->is_suspended ? 'Suspended' : 'Aktif',
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }
}