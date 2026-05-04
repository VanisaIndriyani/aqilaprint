<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $orders = Order::with(['user', 'items'])
            ->where('payment_status', 'awaiting_verification')
            ->orderByDesc('id')
            ->paginate(20);

        $now = Carbon::now();

        $summary = [
            'revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'orders_count' => Order::count(),
            'completed_count' => Order::where('status', 'completed')->count(),
            'month_revenue' => Order::where('payment_status', 'paid')
                ->whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->sum('total'),
            'today_orders' => Order::whereDate('created_at', $now->toDateString())->count(),
            'awaiting_verification_count' => Order::where('payment_status', 'awaiting_verification')->count(),
        ];

        $salesRaw = Order::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as ym, SUM(total) as total')
            ->where('payment_status', 'paid')
            ->where('created_at', '>=', $now->copy()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $chartLabels = [];
        $chartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $ymKey = $month->format('Y-m');
            $label = $month->translatedFormat('M Y');
            $found = $salesRaw->firstWhere('ym', $ymKey);
            $chartLabels[] = $label;
            $chartData[] = $found ? (int) $found->total : 0;
        }

        return view('admin.dashboard', compact('orders', 'summary', 'chartLabels', 'chartData'));
    }
    public function verify(Order $order)
    {
        $order->payment_status = 'paid';
        $order->status = 'processing';
        $order->save();
        return back()->with('success', 'Pembayaran diverifikasi');
    }
    public function reject(Order $order)
    {
        $order->payment_status = 'rejected';
        $order->save();
        return back()->with('error', 'Pembayaran ditolak');
    }
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'items'])->orderByDesc('id');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status'));
        }
        $orders = $query->paginate(25)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }
    public function showOrder(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
        ]);
        $order->status = $data['status'];
        $order->save();
        return back()->with('success', 'Status pesanan diperbarui');
    }
    public function exportOrdersPdf(Request $request)
    {
        $query = Order::with('user')->orderByDesc('id');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status'));
        }
        $orders = $query->get();
        $generatedAt = Carbon::now();
        $filters = $request->only('status', 'payment_status');

        $pdf = Pdf::loadView('admin.orders.export_pdf', compact('orders', 'generatedAt', 'filters'))
            ->setPaper('A4', 'portrait');

        $filename = 'laporan-pesanan-' . $generatedAt->format('Ymd-His') . '.pdf';
        return $pdf->download($filename);
    }
}
