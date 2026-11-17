<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Admin pusat kedua, supaya penghapusan bisa diputuskan oleh orang yang berbeda dari pengaju.
 * Aman dijalankan berulang (dilewati kalau emailnya sudah ada).
 * Jalankan: php artisan db:seed --class=SecondHqAdminSeeder
 */
class SecondHqAdminSeeder extends Seeder
{
    public const EMAIL = 'hq2@finguard.test';

    public function run(): void
    {
        if (DB::table('users')->where('email', self::EMAIL)->exists()) {
            return;
        }

        $roleId = DB::table('roles')->where('role_name', 'hq_admin')->value('role_id');

        DB::table('users')->insert([
            'branch_id'     => null,
            'role_id'       => $roleId,
            'name'          => 'Admin Pusat 2',
            'email'         => self::EMAIL,
            'password_hash' => Hash::make(UserSeeder::DEMO_PASSWORD),
            'status'        => 'active',
        ]);
    }
}
