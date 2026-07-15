<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('password'),
        ]);

        collect([
            ['code' => 'PRD-001', 'name' => 'Cotton Fabric', 'unit' => 'Meter', 'price' => 25000, 'stock' => 100, 'description' => 'Sample master product.'],
            ['code' => 'PRD-002', 'name' => 'Polyester Thread', 'unit' => 'Roll', 'price' => 15000, 'stock' => 80, 'description' => 'Sample master product.'],
            ['code' => 'PRD-003', 'name' => 'Plastic Button', 'unit' => 'Pack', 'price' => 12000, 'stock' => 50, 'description' => 'Sample master product.'],
        ])->each(function (array $product): void {
            Product::query()->updateOrCreate(['code' => $product['code']], $product);
        });
    }
}
