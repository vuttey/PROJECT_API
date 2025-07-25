<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('staff')->truncate();
        DB::table('staff')->insert([
            [
                'id' => 1,
                'position_id' => 1,
                'name' => 'Keo Mengkheang',
                'gender' => 'male',
                'dob' => '2000-10-10',
                'pob' => 'Phnom Penh',
                'address' => 'No.12, Street 200, Phnom Penh',
                'phone' => '010100000',
                'nation_id_card' => 'ID000000001',
                'created_at' => now(),
                'updated_at' => null,
            ],
            [
                'id' => 2,
                'position_id' => 2,
                'name' => 'Chan Sreyneang',
                'gender' => 'female',
                'dob' => '2000-10-10',
                'pob' => 'Siem Reap',
                'address' => 'Wat Bo Village, Siem Reap',
                'phone' => '020200000',
                'nation_id_card' => 'ID000000002',
                'created_at' => now(),
                'updated_at' => null,
            ],
            [
                'id' => 3,
                'position_id' => 3,
                'name' => 'Phan Narith',
                'gender' => 'male',
                'dob' => '2000-10-10',
                'pob' => 'Battambang',
                'address' => 'Street 3, Battambang City',
                'phone' => '030300000',
                'nation_id_card' => 'ID000000003',
                'created_at' => now(),
                'updated_at' => null,
            ],
        ]);
    }
}
