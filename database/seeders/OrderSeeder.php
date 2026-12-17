<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('orders')->insert(
           [
             [
                'customer_id' => 2,
                'payment_method' => 'Cash on Delivery',
                'location' => 'Kathmandu',
                'total' => 1450,
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 3,
                'payment_method' => 'eSewa',
                'location' => 'Pokhara',
                'total' => 2200,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 4,
                'payment_method' => 'Cash on Delivery',
                'location' => 'Lalitpur',
                'total' => 1850,
                'status' => 'delivered',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 5,
                'payment_method' => 'eSewa',
                'location' => 'Bhaktapur',
                'total' => 950,
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 2,
                'payment_method' => 'Cash on Delivery',
                'location' => 'Kathmandu',
                'total' => 3100,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 3,
                'payment_method' => 'eSewa',
                'location' => 'Pokhara',
                'total' => 1250,
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 4,
                'payment_method' => 'Cash on Delivery',
                'location' => 'Dharan',
                'total' => 1680,
                'status' => 'delivered',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 5,
                'payment_method' => 'eSewa',
                'location' => 'Butwal',
                'total' => 2600,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 2,
                'payment_method' => 'Cash on Delivery',
                'location' => 'Lalitpur',
                'total' => 800,
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 3,
                'payment_method' => 'eSewa',
                'location' => 'Kathmandu',
                'total' => 1950,
                'status' => 'delivered',
                'created_at' => now(),
                'updated_at' => now(),
            ],
           ]
        );
    }
}
