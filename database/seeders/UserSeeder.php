<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /** Password semua akun demo. Hanya untuk demo, jangan dipakai di luar itu. */
    public const DEMO_PASSWORD = 'Password123!';

    /**
     * [user_id, branch_id, role_id, nama, email]
     * role_id: 1 staff, 2 branch_admin, 3 hq_admin, 4 auditor
     */
    public const ACCOUNTS = [
        [1,  null, 3, 'Admin Pusat',         'hq@finguard.test'],
        [2,  null, 4, 'Auditor Keamanan',    'auditor@finguard.test'],

        [3,  1, 2, 'Admin Cabang Jakarta',   'admin.jkt@finguard.test'],
        [4,  1, 1, 'Staf Jakarta 1',         'staf1.jkt@finguard.test'],
        [5,  1, 1, 'Staf Jakarta 2',         'staf2.jkt@finguard.test'],

        [6,  2, 2, 'Admin Cabang Bandung',   'admin.bdg@finguard.test'],
        [7,  2, 1, 'Staf Bandung 1',         'staf1.bdg@finguard.test'],
        [8,  2, 1, 'Staf Bandung 2',         'staf2.bdg@finguard.test'],

        [9,  3, 2, 'Admin Cabang Surabaya',  'admin.sby@finguard.test'],
        [10, 3, 1, 'Staf Surabaya 1',        'staf1.sby@finguard.test'],
        [11, 3, 1, 'Staf Surabaya 2',        'staf2.sby@finguard.test'],
    ];

    public function run(): void
    {
        $hash = Hash::make(self::DEMO_PASSWORD);

        $rows = [];
        foreach (self::ACCOUNTS as [$id, $branch, $role, $name, $email]) {
            $rows[] = [
                'user_id'       => $id,
                'branch_id'     => $branch,
                'role_id'       => $role,
                'name'          => $name,
                'email'         => $email,
                'password_hash' => $hash,
                'status'        => 'active',
            ];
        }
        DB::table('users')->insert($rows);
    }
}
