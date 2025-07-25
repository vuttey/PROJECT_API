<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProductSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('product')->truncate();
        DB::table('product')->insert([
            [
                'name' => 'Green Tea Latte',
                'cost' => 1.50,
                'price' => 2.80,
                'image' => 'green-tea-latte.jpg',
                'description' => 'A smooth blend of matcha green tea and milk.',
                'category_id' => 1,
                'created_at' => '2025-01-01 12:00:00',
                'updated_at' => null,
            ],
            [
                'name' => 'Black Coffee',
                'cost' => 1.00,
                'price' => 2.00,
                'image' => 'black-coffee.jpg',
                'description' => 'Freshly brewed black coffee with rich aroma.',
                'category_id' => 1,
                'created_at' => '2025-01-01 12:00:00',
                'updated_at' => null,
            ],
            [
                'name' => 'Oreo',
                'cost' => 0.50,
                'price' => 1.25,
                'image' => 'oreo.jpg',
                'description' => 'Classic Oreo cookie with cream filling.',
                'category_id' => 2,
                'created_at' => '2025-01-01 12:00:00',
                'updated_at' => null,
            ],
            [
                'name' => 'Cheesecake Slice',
                'cost' => 2.00,
                'price' => 3.50,
                'image' => 'cheesecake.jpg',
                'description' => 'A creamy slice of cheesecake dessert.',
                'category_id' => 3,
                'created_at' => '2025-01-01 12:00:00',
                'updated_at' => null,
            ],
        ]);
    }
}
