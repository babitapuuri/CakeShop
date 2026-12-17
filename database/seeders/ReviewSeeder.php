<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('reviews')->insert(
            [
                [
                'customer_id' => 2,
                'cake_id' => 1,
                'rating' => 4,
                'comment' => 'It was really tasty!! <3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 2,
                'cake_id' => 7,
                'rating' => 5,
                'comment' => 'Absolutely delicious and fresh!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 3,
                'cake_id' => 14,
                'rating' => 4,
                'comment' => 'Really good taste, loved the texture.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 4,
                'cake_id' => 3,
                'rating' => 5,
                'comment' => 'Perfect sweetness and very soft!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 5,
                'cake_id' => 1,
                'rating' => 3,
                'comment' => 'Good cake but could be a bit more moist.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 2,
                'cake_id' => 19,
                'rating' => 4,
                'comment' => 'Nice flavor and great quality.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 3,
                'cake_id' => 11,
                'rating' => 5,
                'comment' => 'One of the best cakes I have tried!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 4,
                'cake_id' => 8,
                'rating' => 4,
                'comment' => 'Tasty and well balanced.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 5,
                'cake_id' => 16,
                'rating' => 5,
                'comment' => 'Amazing cake, totally worth it!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 2,
                'cake_id' => 5,
                'rating' => 3,
                'comment' => 'Good, but I prefer a richer flavor.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_id' => 3,
                'cake_id' => 20,
                'rating' => 5,
                'comment' => 'Super soft and flavorful, loved it!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            ]
        );
    }
}
