<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceItemSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('invoice_item')->truncate();

        DB::table('invoice_item')->insert([
            [
                'invoice_id' => 1,
                'product_id' => 1,
                'qty' => 2,
                'price' => 2.80,
                'created_at' => '2025-07-01 10:00:00',
                'updated_at' => null,
            ],
            [
                'invoice_id' => 1,
                'product_id' => 3,
                'qty' => 1,
                'price' => 1.25,
                'created_at' => '2025-07-01 10:00:00',
                'updated_at' => null,
            ],
            [
                'invoice_id' => 2,
                'product_id' => 2,
                'qty' => 2,
                'price' => 2.00,
                'created_at' => '2025-07-02 11:30:00',
                'updated_at' => null,
            ],
        ]);
    }
}
