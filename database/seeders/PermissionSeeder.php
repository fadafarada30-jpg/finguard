<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            1  => ['transactions.create',       'Input transaksi (cabang sendiri)'],
            2  => ['transactions.view_own',     'Lihat transaksi buatan sendiri'],
            3  => ['transactions.view_branch',  'Lihat semua transaksi di cabangnya'],
            4  => ['transactions.view_all',     'Lihat transaksi semua cabang (read-only)'],
            5  => ['transactions.void',         'Void transaksi (alasan wajib)'],
            6  => ['transactions.approve',      'Approve transaksi di atas batas nominal'],
            7  => ['reports.branch',            'Laporan cabang'],
            8  => ['reports.consolidated',      'Laporan konsolidasi semua cabang'],
            9  => ['users.manage_branch',       'Kelola staf cabangnya'],
            10 => ['branches.manage',           'Kelola cabang dan admin cabang'],
            11 => ['accounts.toggle_staff',     'Aktif/nonaktifkan akun staf cabangnya'],
            12 => ['accounts.toggle_branch_admin', 'Aktif/nonaktifkan akun admin cabang'],
            13 => ['audit.view_all',            'Lihat audit log dan percobaan login semua cabang'],
            14 => ['audit.view_branch',         'Lihat audit log cabangnya (opsional)'],
        ];

        $rows = [];
        foreach ($permissions as $id => [$name, $desc]) {
            $rows[] = ['permission_id' => $id, 'permission_name' => $name, 'description' => $desc];
        }
        DB::table('permissions')->insert($rows);

        // Sesuai matriks hak akses. Tidak ada role yang punya permission "ubah/hapus transaksi".
        $map = [
            1 => [1, 2],                          // staff
            2 => [3, 5, 6, 7, 9, 11, 14],         // branch_admin
            3 => [4, 6, 7, 8, 10, 12],            // hq_admin
            4 => [13],                            // auditor
        ];

        $pivot = [];
        foreach ($map as $roleId => $permIds) {
            foreach ($permIds as $permId) {
                $pivot[] = ['role_id' => $roleId, 'permission_id' => $permId];
            }
        }
        DB::table('role_permissions')->insert($pivot);
    }
}
