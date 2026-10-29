<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data transaksi demo. Semua lewat jalur yang sama dengan aplikasi, jadi trigger
 * di database ikut menguji datanya: transaksi dibuat staf, approve/void oleh admin.
 */
class TransactionSeeder extends Seeder
{
    private const PER_BRANCH = 45;

    public function run(): void
    {
        mt_srand(20261029); // hasil sama setiap kali seeding

        // branch_id => admin cabang, staf, batas approval, kategori yang boleh dipakai
        $branches = [
            1 => ['admin' => 3, 'staff' => [4, 5],   'threshold' => 5000000, 'extra_cats' => [8, 8]],
            2 => ['admin' => 6, 'staff' => [7, 8],   'threshold' => 3000000, 'extra_cats' => []],
            3 => ['admin' => 9, 'staff' => [10, 11], 'threshold' => 3000000, 'extra_cats' => []],
        ];
        $hqAdmin = 1;

        // category_id => [tipe, min (ribu), max (ribu), contoh deskripsi]
        $categories = [
            1 => ['income',  150,  2500, ['Penjualan harian', 'Penjualan online', 'Pesanan pelanggan']],
            2 => ['income',   50,   800, ['Jasa tambahan', 'Penjualan limbah', 'Bunga/denda']],
            3 => ['expense', 300,  6000, ['Belanja bahan baku', 'Restock supplier', 'Bahan pokok']],
            4 => ['expense', 3000, 9000, ['Gaji karyawan', 'Lembur karyawan', 'Bonus bulanan']],
            5 => ['expense', 6000, 12000, ['Sewa tempat', 'Perpanjang sewa']],
            6 => ['expense', 400,  2500, ['Tagihan listrik', 'Tagihan air', 'Internet']],
            7 => ['expense',  50,  1500, ['Perlengkapan', 'Transportasi', 'Kebersihan']],
            8 => ['income',  2000, 8000, ['Katering event', 'Katering kantor']],
        ];
        $voidReasons = ['Salah input nominal', 'Transaksi ganda', 'Salah kategori', 'Dibatalkan pelanggan'];

        // Bobot kategori: penjualan paling sering muncul
        $baseCats = [1, 1, 1, 1, 1, 1, 2, 3, 3, 3, 4, 5, 6, 6, 7, 7, 7];

        foreach ($branches as $branchId => $b) {
            $pool = array_merge($baseCats, $b['extra_cats']);

            for ($i = 0; $i < self::PER_BRANCH; $i++) {
                $catId = $pool[mt_rand(0, count($pool) - 1)];
                [$type, $min, $max, $descs] = $categories[$catId];

                $amount   = mt_rand($min, $max) * 1000;
                $day      = date('Y-m-d', strtotime('-' . mt_rand(0, 59) . ' days'));
                $created  = sprintf('%s %02d:%02d:%02d', $day, mt_rand(8, 20), mt_rand(0, 59), mt_rand(0, 59));
                $creator  = $b['staff'][mt_rand(0, count($b['staff']) - 1)];
                $needsApproval = $amount >= $b['threshold'];

                $id = DB::table('transactions')->insertGetId([
                    'branch_id'        => $branchId,
                    'created_by'       => $creator,
                    'category_id'      => $catId,
                    'type'             => $type,
                    'amount'           => $amount,
                    'description'      => $descs[mt_rand(0, count($descs) - 1)] . ' #' . mt_rand(100, 999),
                    'transaction_date' => $day,
                    'status'           => $needsApproval ? 'pending_approval' : 'posted',
                    'created_at'       => $created,
                ], 'transaction_id');

                if ($needsApproval && mt_rand(1, 100) <= 75) {
                    // Nominal sangat besar disetujui admin pusat, sisanya admin cabang
                    $approver = $amount >= 8000000 ? $hqAdmin : $b['admin'];
                    DB::table('transactions')->where('transaction_id', $id)->update([
                        'status'      => 'posted',
                        'approved_by' => $approver,
                        'approved_at' => date('Y-m-d H:i:s', strtotime($created) + mt_rand(1800, 86400)),
                    ]);
                } elseif (! $needsApproval && mt_rand(1, 100) <= 6) {
                    DB::table('transactions')->where('transaction_id', $id)->update([
                        'status'      => 'voided',
                        'voided_by'   => $b['admin'],
                        'voided_at'   => date('Y-m-d H:i:s', strtotime($created) + mt_rand(3600, 172800)),
                        'void_reason' => $voidReasons[mt_rand(0, count($voidReasons) - 1)],
                    ]);
                }
            }
        }
    }
}
