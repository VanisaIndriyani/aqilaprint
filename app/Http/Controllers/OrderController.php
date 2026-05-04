<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }
    public function show(Order $order)
    {
        $user = auth()->user();

        if (!$user || ($user->id != $order->user_id && $user->role !== 'admin')) {
            return redirect('/')->with('error', 'Tidak diizinkan');
        }
        $order->load(['items.product']);
        return view('orders.show', compact('order'));
    }
    public function uploadProof(Request $request, Order $order)
    {
        $user = auth()->user();

        if (!$user || $user->id != $order->user_id) {
            return back()->with('error', 'Tidak diizinkan');
        }
        $data = $request->validate([
            'proof' => ['required', 'file', 'mimes:png,jpg,jpeg,pdf', 'max:5120'],
        ]);
        if ($order->payment_proof_path) {
            Storage::disk('public')->delete($order->payment_proof_path);
        }
        $order->payment_proof_path = $request->file('proof')->store('payments', 'public');
        $order->payment_status = 'awaiting_verification';
        $order->save();
        return back()->with('success', 'Bukti pembayaran diunggah, menunggu verifikasi');
    }

    public function viewProof(Order $order)
    {
        $user = auth()->user();

        if (!$user || ($user->id != $order->user_id && $user->role !== 'admin')) {
            abort(Response::HTTP_FORBIDDEN);
        }

        if (!$order->payment_proof_path) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $path = storage_path('app/public/' . $order->payment_proof_path);

        if (!file_exists($path)) {
            abort(Response::HTTP_NOT_FOUND);
        }

        return response()->file($path);
    }

    public function viewDesign(\App\Models\OrderItem $item)
    {
        $user = auth()->user();

        if (
            !$user ||
            ($user->id != $item->order->user_id && $user->role !== 'admin')
        ) {
            abort(Response::HTTP_FORBIDDEN);
        }

        if (!$item->design_path) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $path = storage_path('app/public/' . $item->design_path);

        if (!file_exists($path)) {
            abort(Response::HTTP_NOT_FOUND);
        }

        return response()->file($path);
    }
}
