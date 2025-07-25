<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CategorySeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('category')->truncate();
        DB::table('category')->insert([
                [
                    'name' => 'Beverages',
                    'description' => 'All kinds of drinkable products such as tea, coffee, juice, and soft drinks.',
                ],
                [
                    'name' => 'Snacks',
                    'description' => 'All types of quick bites including chips, pastries, cookies, and light food items.',
                ],
                [
                    'name' => 'Desserts',
                    'description' => 'Sweet treats such as cakes, puddings, ice creams, and other after-meal delights.',
                ]
            ]
        );
    }
}
