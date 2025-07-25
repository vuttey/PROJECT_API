<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('position')->truncate();
        DB::table('position')->insert([
            [
                'branch_id' => 1,
                'name' => 'Manager',
                'description' => 'Oversees operations and staff.',
                'created_at' => now(),
                'updated_at' => null,
            ],
            [
                'branch_id' => 1,
                'name' => 'Cashier',
                'description' => 'Handles customer payments and billing.',
                'created_at' => now(),
                'updated_at' => null,
            ],
            [
                'branch_id' => 2,
                'name' => 'Supervisor',
                'description' => 'Manages daily activities and workflow.',
                'created_at' => now(),
                'updated_at' => null,
            ],
            [
                'branch_id' => 3,
                'name' => 'Security',
                'description' => 'Ensures safety and security of the premises.',
                'created_at' => now(),
                'updated_at' => null,
            ],
        ]);
    }
}
