<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('branches')->insert([
            ['branch_id' => 1, 'branch_code' => 'JKT', 'branch_name' => 'Cabang Jakarta',   'address' => 'Jl. Sudirman No. 10, Jakarta',  'is_active' => true],
            ['branch_id' => 2, 'branch_code' => 'BDG', 'branch_name' => 'Cabang Bandung',   'address' => 'Jl. Braga No. 25, Bandung',     'is_active' => true],
            ['branch_id' => 3, 'branch_code' => 'SBY', 'branch_name' => 'Cabang Surabaya',  'address' => 'Jl. Tunjungan No. 8, Surabaya', 'is_active' => true],
        ]);
    }
}
