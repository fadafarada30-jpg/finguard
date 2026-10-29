<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalRuleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('approval_rules')->insert([
            ['branch_id' => 1, 'amount_threshold' => 5000000],
            ['branch_id' => 2, 'amount_threshold' => 3000000],
            ['branch_id' => 3, 'amount_threshold' => 3000000],
        ]);
    }
}
