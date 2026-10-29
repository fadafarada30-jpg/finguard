<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['role_id' => 1, 'role_name' => 'staff',        'description' => 'Staf/kasir: menginput transaksi untuk cabangnya'],
            ['role_id' => 2, 'role_name' => 'branch_admin', 'description' => 'Admin cabang: approve/void transaksi dan kelola staf cabangnya'],
            ['role_id' => 3, 'role_name' => 'hq_admin',     'description' => 'Admin pusat: laporan konsolidasi (read-only) dan kelola cabang'],
            ['role_id' => 4, 'role_name' => 'auditor',      'description' => 'Auditor keamanan: audit log dan percobaan login, tanpa akses nominal'],
        ]);
    }
}
