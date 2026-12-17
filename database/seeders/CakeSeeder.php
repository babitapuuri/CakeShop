<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CakeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cakes')->insert([
            [
                'id' => 1,
                'category_id' => 1,
                'name' => 'Classic Chocolate Cake',
                'description' => 'Moist chocolate layered cake',
                'price' => 120,
                'image' => 'cakeimage1.jpeg',
                'status' => 1
            ],
            [
                'id' => 2,
                'category_id' => 1,
                'name' => 'Dark Chocolate Truffle',
                'description' => 'Rich dark chocolate truffle cake',
                'price' => 150,
                'image' => 'cakeimage5.jpeg',
                'status' => 1
            ],
            [
                'id' => 3,
                'category_id' => 2,
                'name' => 'Fresh Fruit Cake',
                'description' => 'Cake topped with seasonal fruits',
                'price' => 110,
                'image' => 'cakeimage7.jpeg',
                'status' => 1
            ],
            [
                'id' => 4,
                'category_id' => 2,
                'name' => 'Mango Delight',
                'description' => 'Mango flavored cream cake',
                'price' => 1300,
                'image' => 'cakeimage6.jpeg',
                'status' => 1
            ],
            [
                'id' => 5,
                'category_id' => 3,
                'name' => 'Wedding Premium Cake',
                'description' => 'Elegant multi-tier wedding cake',
                'price' => 450,
                'image' => 'cakeimage8.jpeg',
                'status' => 1
            ],
            [
                'id' => 6,
                'category_id' => 4,
                'name' => 'Unicorn Birthday Cake',
                'description' => 'Unicorn themed birthday cake',
                'price' => 200,
                'image' => 'cakeimage9.jpeg',
                'status' => 1
            ],
            [
                'id' => 7,
                'category_id' => 5,
                'name' => 'Vanilla Cupcakes (6 pcs)',
                'description' => 'Soft vanilla cupcakes with cream',
                'price' => 600,
                'image' => 'cakeimage10.jpeg',
                'status' => 1
            ],
            [
                'id' => 8,
                'category_id' => 6,
                'name' => 'New York Cheesecake',
                'description' => 'Classic creamy cheesecake',
                'price' => 180,
                'image' => 'cakeimage11.jpeg',
                'status' => 1
            ],
            [
                'id' => 9,
                'category_id' => 8,
                'name' => 'Black Forest Supreme',
                'description' => 'Chocolate, cherry, and cream cake',
                'price' => 150,
                'image' => 'cakeimage12.jpeg',
                'status' => 1
            ],
            [
                'id' => 10,
                'category_id' => 9,
                'name' => 'Red Velvet Cake',
                'description' => 'Soft red cake with cream cheese frosting',
                'price' => 160,
                'image' => 'cakeimage13.jpeg',
                'status' => 1
            ],
            [
                'id' => 11,
                'category_id' => 10,
                'name' => 'Cartoon Theme Cake',
                'description' => 'Kids cartoon theme cake',
                'price' => 170,
                'image' => 'cakeimage14.jpeg',
                'status' => 1
            ],
            [
                'id' => 12,
                'category_id' => 12,
                'name' => 'Fully Custom Cake',
                'description' => 'Customized according to request',
                'price' => 250,
                'image' => 'cakeimage15.jpeg',
                'status' => 1
            ],
            [
                'id' => 13,
                'category_id' => 6,
                'name' => 'Blueberry swirl cheesecake',
                'description' => 'A creamy vanilla cheesecake with rich blueberry puree swirled throughout and topped with fresh berries',
                'price' => 200,
                'image' => 'cakeimage16.jpeg',
                'status' => 1
            ],
            [
                'id' => 14,
                'category_id' => 8,
                'name' => 'Ferrero Rocher Chocolate Fantasy',
                'description' => 'Rich chocolate sponge layered with hazelnut cream, crushed Ferrerro, and glossy chocolate ganache',
                'price' => 185,
                'image' => 'cakeimage17.jpeg',
                'status' => 1
            ],
            [
                'id' => 15,
                'category_id' => 2,
                'name' => 'Tropical Mango Delight',
                'description' => 'A soft vanilla cake filled with mango pulp, fresh mango chunks, and topped with mango glaze.',
                'price' => 155,
                'image' => 'cakeimage22.jpeg',
                'status' => 1
            ],
            [
                'id' => 16,
                'category_id' => 5,
                'name' => 'Unicorn Rainbow Cupcakes (6 pcs)',
                'description' => 'Colorful vanilla cupcakes topped with rainbow buttercream and edible glitter, perfect for celebrations.',
                'price' => 120,
                'image' => 'cakeimage18.jpeg',
                'status' => 1
            ],
            [
                'id' => 17,
                'category_id' => 7,
                'name' => 'Classic Strawberry Ice Cream Cake',
                'description' => 'Strawberry ice cream layered with soft sponge cake, topped with whipped cream and strawberry syrup.',
                'price' => 175,
                'image' => 'cakeimage19.jpeg',
                'status' => 1
            ],
            [
                'id' => 18,
                'category_id' => 8,
                'name' => 'Dark Forest Deluxe',
                'description' => 'Extra-dark chocolate sponge, cherry compote, whipped cream layers, and chocolate shavings.',
                'price' => 180,
                'image' => 'cakeimage20.jpeg',
                'status' => 1
            ],
            [
                'id' => 19,
                'category_id' => 9,
                'name' => 'Crimson Velvet Swirl',
                'description' => 'Smooth, moist red velvet cake layered with rich cream cheese frosting and white chocolate curls.',
                'price' => 1700,
                'image' => 'cakeimage21.jpeg',
                'status' => 1
            ],
            [
                'id' => 20,
                'category_id' => 11,
                'name' => 'Pure Vegan Chocolate Truffle',
                'description' => 'A dairy-free, egg-free moist chocolate cake with silky vegan ganache topping.',
                'price' => 160,
                'image' => 'cakeimage23.jpeg',
                'status' => 1
            ],



        ]);
    }
}
