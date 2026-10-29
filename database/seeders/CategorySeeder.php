<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            // Kategori global (branch_id NULL)
            ['category_id' => 1, 'branch_id' => null, 'name' => 'Penjualan',       'type' => 'income'],
            ['category_id' => 2, 'branch_id' => null, 'name' => 'Pendapatan Lain', 'type' => 'income'],
            ['category_id' => 3, 'branch_id' => null, 'name' => 'Bahan Baku',      'type' => 'expense'],
            ['category_id' => 4, 'branch_id' => null, 'name' => 'Gaji Karyawan',   'type' => 'expense'],
            ['category_id' => 5, 'branch_id' => null, 'name' => 'Sewa',            'type' => 'expense'],
            ['category_id' => 6, 'branch_id' => null, 'name' => 'Listrik & Air',   'type' => 'expense'],
            ['category_id' => 7, 'branch_id' => null, 'name' => 'Operasional',     'type' => 'expense'],
            // Kategori khusus satu cabang (demo pembatasan per cabang)
            ['category_id' => 8, 'branch_id' => 1,    'name' => 'Katering Event',  'type' => 'income'],
        ]);
    }
}
