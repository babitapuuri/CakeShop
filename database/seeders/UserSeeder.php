<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(
            [
                [
                'id' => 1,
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'), 
                'role' => 'admin',
                'phone' => '',
                'address' => '',
                'uimage' => '',
            ],
            [
                'id' => 2,
                'name' => 'Ayush',
                'email' => 'ayush@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '9812345678',
                'address' => 'Kathmandu, Nepal',
                'uimage' => '',
            ],
            [
                'id' => 3,
                'name' => 'aryan',
                'email' => 'aryan@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '9841122334',
                'address' => 'Lalitpur, Nepal',
                'uimage' => '',
            ],
            [
                'id' => 4,
                'name' => 'Rohan',
                'email' => 'rohan@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '9800123456',
                'address' => 'Bhaktapur, Nepal',
                'uimage' => '',
            ],
            [
                'id' => 5,
                'name' => 'ayushi',
                'email' => 'ayushi@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '9865321478',
                'address' => 'Pokhara, Nepal',
                'uimage' => '',
            ],
            [
                'id' => 6,
                'name' => 'Abhi',
                'email' => 'abhi@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '9823412345',
                'address' => 'Butwal, Nepal',
                'uimage' => '',
            ],
            ]
        );
    }
}
