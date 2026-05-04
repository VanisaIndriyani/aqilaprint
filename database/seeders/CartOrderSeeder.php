<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class CartOrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->take(4)->get();
        $products = Product::take(5)->get();

        if ($customers->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($customers as $index => $customer) {
            $product = $products[$index % $products->count()];
            CartItem::updateOrCreate(
                [
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                ],
                [
                    'quantity' => 1 + $index,
                    'design_path' => null,
                ]
            );
        }

        $customerIds = $customers->pluck('id')->values();

        for ($i = 0; $i < 5; $i++) {
            $userId = $customerIds[$i % $customerIds->count()];
            $product = $products[$i % $products->count()];
            $quantity = 1 + ($i % 3);
            $total = $product->price * $quantity;

            $order = Order::create([
                'user_id' => $userId,
                'total' => $total,
                'status' => $i < 2 ? 'processing' : 'pending',
                'payment_status' => $i === 0 ? 'paid' : ($i === 1 ? 'awaiting_verification' : 'pending'),
                'payment_proof_path' => null,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
                'design_path' => null,
            ]);
        }
    }
}

