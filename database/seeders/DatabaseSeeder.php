<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create sample products
        $products = [
            [
                'name' => 'Tomat Segar',
                'price' => 15000,
                'description' => 'Tomat merah segar pilihan',
                'slug' => 'tomat-segar',
            ],
            [
                'name' => 'Bayam Organik',
                'price' => 12000,
                'description' => 'Bayam organik tanpa pestisida',
                'slug' => 'bayam-organik',
            ],
            [
                'name' => 'Wortel Premium',
                'price' => 18000,
                'description' => 'Wortel premium berkualitas tinggi',
                'slug' => 'wortel-premium',
            ],
            [
                'name' => 'Bawang Merah',
                'price' => 20000,
                'description' => 'Bawang merah pilihan',
                'slug' => 'bawang-merah',
            ],
        $products = [
            [
                'name' => 'Tomat Segar',
                'price' => 15000,
                'description' => 'Tomat merah segar pilihan',
                'slug' => 'tomat-segar',
            ],
            [
                'name' => 'Bayam Organik',
                'price' => 12000,
                'description' => 'Bayam organik tanpa pestisida',
                'slug' => 'bayam-organik',
            ],
            [
                'name' => 'Wortel Premium',
                'price' => 18000,
                'description' => 'Wortel premium berkualitas tinggi',
                'slug' => 'wortel-premium',
            ],
            [
                'name' => 'Bawang Merah',
                'price' => 20000,
                'description' => 'Bawang merah pilihan',
                'slug' => 'bawang-merah',
            ],
            [
                'name' => 'Kol Hijau',
                'price' => 14000,
                'description' => 'Kol hijau segar',
                'slug' => 'kol-hijau',
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'name' => $product['name'],
                'price' => $product['price'],
                'description' => $product['description'],
                'slug' => $product['slug'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create sample transactions
        $transaction = DB::table('transactions')->insertGetId([
            'user_id' => $user->id,
            'total_price' => 45000,
            'status' => 'completed',
            'notes' => 'Pembayaran sudah diterima',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create sample transaction items
        DB::table('transaction_items')->insert([
            [
                'user_id' => $user->id,
                'product_id' => 1,
                'transaction_id' => $transaction,
                'quantity' => 2,
                'price' => 15000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'product_id' => 2,
                'transaction_id' => $transaction,
                'quantity' => 1,
                'price' => 12000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'product_id' => 3,
                'transaction_id' => $transaction,
                'quantity' => 1,
                'price' => 18000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create sample carts
        DB::table('carts')->insert([
            [
                'user_id' => $user->id,
                'product_id' => 4,
                'quantity' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'product_id' => 5,
                'quantity' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
