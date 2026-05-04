<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderByDesc('id')->paginate(12);
        return view('catalog.index', compact('products'));
    }
    public function show(Product $product)
    {
        return view('catalog.show', compact('product'));
    }
    public function adminIndex()
    {
        $products = Product::orderBy('name')->paginate(15);
        return view('admin.products.index', compact('products'));
    }
    public function adminCreate()
    {
        return view('admin.products.create');
    }
    public function adminStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }
        Product::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => $imagePath,
        ]);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan');
    }
    public function adminEdit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }
    public function adminUpdate(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
        $imagePath = $product->image_path;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }
        $product->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => $imagePath,
        ]);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui');
    }
    public function adminDestroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus');
    }

    public function image(Product $product)
    {
        if (!$product->image_path) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $path = storage_path('app/public/' . $product->image_path);

        if (!file_exists($path)) {
            abort(Response::HTTP_NOT_FOUND);
        }

        return response()->file($path);
    }
}
