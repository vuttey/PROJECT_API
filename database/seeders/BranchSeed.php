<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('branch')->truncate();
        DB::table('branch')->insert([
            [
                'id' => 1,
                'name' => 'Branch Norodom',
                'location' => 'Phnom Penh',
                'contact_number' => '010100100',
                'created_at' => '2025-01-01 12:00:00',
                'updated_at' => '2025-02-02 12:00:00',
            ],
            [
                'id' => 2,
                'name' => 'Branch Preah Monyvong',
                'location' => 'Phnom Penh',
                'contact_number' => '010200200',
                'created_at' => '2025-02-02 12:00:00',
                'updated_at' => null,
            ],
            [
                'id' => 3,
                'name' => 'Branch Toulkork',
                'location' => 'Phnom Penh',
                'contact_number' => '010300300',
                'created_at' => '2025-03-03 18:00:00',
                'updated_at' => null,
            ],
            [
                'id' => 4,
                'name' => 'Branch Heritage',
                'location' => 'Siem Reap',
                'contact_number' => '010400400',
                'created_at' => '2025-07-20 18:00:00',
                'updated_at' => null,
            ],
        ]);
    }
}
