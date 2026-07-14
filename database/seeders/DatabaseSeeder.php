<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('password'),
        ]);

        collect([
            ['code' => 'BRG-001', 'name' => 'Kain Katun', 'unit' => 'Meter', 'price' => 25000, 'stock' => 100, 'description' => 'Master barang contoh.'],
            ['code' => 'BRG-002', 'name' => 'Benang Polyester', 'unit' => 'Roll', 'price' => 15000, 'stock' => 80, 'description' => 'Master barang contoh.'],
            ['code' => 'BRG-003', 'name' => 'Kancing Plastik', 'unit' => 'Pack', 'price' => 12000, 'stock' => 50, 'description' => 'Master barang contoh.'],
        ])->each(function (array $item): void {
            Item::query()->updateOrCreate(['code' => $item['code']], $item);
        });
    }
}
