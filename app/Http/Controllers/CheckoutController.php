<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $items = CartItem::with('product')->where('user_id', $request->user()->id)->get();
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        $paymentMethods = Order::paymentMethods();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong, tidak bisa melanjutkan ke checkout.');
        }

        return view('checkout.index', compact('items', 'total', 'paymentMethods'));
    }

    public function place(Request $request, GoogleDriveService $driveService)
    {
        $data = $request->validate(
            [
                'customer_name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:30'],
                'address' => ['required', 'string', 'max:1000'],
                'notes' => ['nullable', 'string', 'max:2000'],
                'payment_method' => ['required', 'string', 'in:bank_transfer,ewallet,qris'],
                'designs' => ['nullable', 'array'],
                'designs.*' => ['file', 'max:102400'],
            ],
            [
                'designs.*.uploaded' => 'File desain gagal di-upload. Biasanya karena ukuran melebihi batas server hosting. Coba kompres ke ZIP atau perkecil ukuran file.',
            ]
        );
        $items = CartItem::with('product')->where('user_id', $request->user()->id)->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong, tidak bisa membuat pesanan.');
        }
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        $designFiles = $request->file('designs', []);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'notes' => $data['notes'] ?? null,
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => $data['payment_method'],
        ]);
        foreach ($items as $item) {
            $designPath = $item->design_path;
            $driveFileId = null;
            $uploadedDesign = $designFiles[$item->id] ?? null;

            if ($uploadedDesign) {
                if ($designPath) {
                    Storage::disk('public')->delete($designPath);
                }
                $designPath = $uploadedDesign->store('designs', 'public');

                try {
                    $fullPath = storage_path('app/public/' . $designPath);
                    $fileName = basename($designPath);
                    $driveFileId = $driveService->uploadDesign($fullPath, $fileName);
                } catch (\Throwable $e) {
                    Log::error('Failed to upload design to Google Drive', [
                        'order_id' => $order->id,
                        'design_path' => $designPath,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
                'design_path' => $designPath,
                'drive_file_id' => $driveFileId,
            ]);
            if ($item->design_path) {
                Storage::disk('public')->delete($item->design_path);
            }
            $item->delete();
        }
        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibuat. Unggah bukti pembayaran untuk verifikasi.');
    }
}
