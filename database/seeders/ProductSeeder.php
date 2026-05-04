<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kartu Nama Full Color',
                'description' => 'Kartu nama full color kertas art carton 260 gsm laminasi doff.',
                'price' => 50000,
                'stock' => 200,
            ],
            [
                'name' => 'Spanduk Outdoor 1x3m',
                'description' => 'Spanduk bahan flexi outdoor 280 gsm ukuran 1x3 meter.',
                'price' => 120000,
                'stock' => 50,
            ],
            [
                'name' => 'Brosur A5 2 Sisi',
                'description' => 'Brosur ukuran A5 2 sisi kertas art paper 150 gsm.',
                'price' => 90000,
                'stock' => 500,
            ],
            [
                'name' => 'Poster A3',
                'description' => 'Poster ukuran A3 kertas art paper 150 gsm full color.',
                'price' => 40000,
                'stock' => 150,
            ],
            [
                'name' => 'Stiker Vinyl',
                'description' => 'Stiker bahan vinyl tahan air, cocok untuk label produk.',
                'price' => 75000,
                'stock' => 1000,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                ]
            );
        }
    }
}
