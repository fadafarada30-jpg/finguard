<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan penting: tabel induk dulu, baru tabel yang bergantung padanya.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            BranchSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            ApprovalRuleSeeder::class,
            TransactionSeeder::class,
            SecurityLogSeeder::class,
        ]);
    }
}
