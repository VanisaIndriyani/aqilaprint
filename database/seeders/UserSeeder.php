<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@aqilaprint.com'],
            [
                'name' => 'Admin AqilaPrint',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $customers = [
            ['name' => 'Budi Santoso', 'email' => 'budi@aqilaprint.test'],
            ['name' => 'Siti Aminah', 'email' => 'siti@aqilaprint.test'],
            ['name' => 'Andi Pratama', 'email' => 'andi@aqilaprint.test'],
            ['name' => 'Rina Lestari', 'email' => 'rina@aqilaprint.test'],
        ];

        foreach ($customers as $customer) {
            User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                ]
            );
        }
    }
}

