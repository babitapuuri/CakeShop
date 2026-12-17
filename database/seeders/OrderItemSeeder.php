<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('orderitem')->insert(
            [        
            [
                'order_id' => 1,
                'cake_id' => 7,
                'quantity' => 1,
                'unit_price' => 600,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 2,
                'cake_id' => 14,
                'quantity' => 2,
                'unit_price' => 370,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 3,
                'cake_id' => 3,
                'quantity' => 1,
                'unit_price' => 110,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 4,
                'cake_id' => 1,
                'quantity' => 1,
                'unit_price' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 5,
                'cake_id' => 12,
                'quantity' => 2,
                'unit_price' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 6,
                'cake_id' => 8,
                'quantity' => 1,
                'unit_price' => 150,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 7,
                'cake_id' => 5,
                'quantity' => 1,
                'unit_price' => 450,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 8,
                'cake_id' => 16,
                'quantity' => 2,
                'unit_price' => 240,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 9,
                'cake_id' => 4,
                'quantity' => 1,
                'unit_price' => 130,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => 10,
                'cake_id' => 20,
                'quantity' => 1,
                'unit_price' => 160,
                'created_at' => now(),
                'updated_at' => now(),
            ],
]
        );
    }
}
