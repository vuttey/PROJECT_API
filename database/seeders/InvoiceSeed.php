<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('invoice')->truncate();
        DB::table('invoice')->insert([
            [
                'user_id' => 1,
                'total' => 10.30,
                'created_at' => '2025-07-01 10:00:00',
                'updated_at' => null,
            ],
            [
                'user_id' => 2,
                'total' => 5.00,
                'created_at' => '2025-07-02 11:30:00',
                'updated_at' => null,
            ],
        ]);
    }
}
