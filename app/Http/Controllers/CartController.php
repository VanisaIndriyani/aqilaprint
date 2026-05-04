<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = CartItem::with('product')->where('user_id', $request->user()->id)->get();
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        return view('cart.index', compact('items', 'total'));
    }
    public function add(Request $request, Product $product)
    {
        $data = $request->validate(
            [
                'quantity' => ['required', 'integer', 'min:1'],
                'design' => ['nullable', 'file', 'mimes:pdf,zip,png,jpg,jpeg,tif,tiff,cdr,ai', 'max:5120'],
            ],
          
        );
        $designPath = null;
        if ($request->hasFile('design')) {
            $designPath = $request->file('design')->store('designs', 'public');
        }
        $item = CartItem::where('user_id', $request->user()->id)->where('product_id', $product->id)->first();
        if ($item) {
            $item->quantity += (int)$data['quantity'];
            if ($designPath) {
                if ($item->design_path) Storage::disk('public')->delete($item->design_path);
                $item->design_path = $designPath;
            }
            $item->save();
        } else {
            CartItem::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'quantity' => (int)$data['quantity'],
                'design_path' => $designPath,
            ]);
        }
        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }
    public function remove(Request $request, CartItem $item)
    {
        $user = $request->user();

        if (!$user || $item->user_id != $user->id) {
            return back()->with('error', 'Tidak diizinkan');
        }
        if ($item->design_path) Storage::disk('public')->delete($item->design_path);
        $item->delete();
        return back()->with('success', 'Item dihapus');
    }
}
