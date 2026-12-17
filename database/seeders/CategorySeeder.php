<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'category_name' => 'Chocolate Cakes',
                'description' => 'Rich chocolate flavored cakes.'
            ],
            [
                'category_name' => 'Fruit Cakes',
                'description' => 'Fresh and fruity cakes.'
            ],
            [
                'category_name' => 'Wedding Cakes',
                'description' => 'Beautiful multi-tier wedding cakes.'
            ],
            [
                'category_name' => 'Birthday Cakes',
                'description' => 'Custom decorated birthday cakes.'
            ],
            [
                'category_name' => 'Cupcakes',
                'description' => 'Small individual cupcakes.'
            ],
            [
                'category_name' => 'Cheesecakes',
                'description' => 'Creamy classic cheesecakes.'
            ],
            [
                'category_name' => 'Ice Cream Cakes',
                'description' => 'Frozen ice cream layered cakes.'
            ],
            [
                'category_name' => 'Black Forest',
                'description' => 'Chocolate sponge with cherries.'
            ],
            [
                'category_name' => 'Red Velvet',
                'description' => 'Classic red velvet cakes.'
            ],
            [
                'category_name' => 'Kids Themed Cakes',
                'description' => 'Cartoon and themed cakes for kids.'
            ],
            [
                'category_name' => 'Eggless Cakes',
                'description' => 'Cakes made without eggs.'
            ],
            [
                'category_name' => 'Custom Cakes',
                'description' => 'Fully customizable cakes.'
            ],
        ]);
    }
}
