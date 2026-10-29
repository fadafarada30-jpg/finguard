<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh untuk halaman Auditor Keamanan.
 * Catatan: kolom "details" sengaja tidak memuat nominal transaksi.
 */
class SecurityLogSeeder extends Seeder
{
    public function run(): void
    {
        $ago = fn (int $minutes): string => date('Y-m-d H:i:s', time() - $minutes * 60);

        $attempts = [];
        $audit    = [];

        // Login normal semua akun demo
        foreach (UserSeeder::ACCOUNTS as [$id, $branch, , , $email]) {
            $minutes = 300 + $id * 37;
            $attempts[] = [
                'user_id' => $id, 'email_attempted' => $email, 'ip_address' => '192.168.1.' . (10 + $id),
                'success' => true, 'failure_reason' => null, 'created_at' => $ago($minutes),
            ];
            $audit[] = [
                'user_id' => $id, 'branch_id' => $branch, 'action' => 'auth.login', 'table_name' => null,
                'record_id' => null, 'status' => 'success', 'ip_address' => '192.168.1.' . (10 + $id),
                'user_agent' => 'Mozilla/5.0', 'details' => null, 'created_at' => $ago($minutes),
            ];
        }

        // Simulasi brute force ke akun Staf Jakarta 1 (user 4): 5 gagal lalu terkunci
        for ($i = 0; $i < 5; $i++) {
            $attempts[] = [
                'user_id' => 4, 'email_attempted' => 'staf1.jkt@finguard.test', 'ip_address' => '203.0.113.50',
                'success' => false, 'failure_reason' => 'Password salah', 'created_at' => $ago(90 - $i),
            ];
            $audit[] = [
                'user_id' => 4, 'branch_id' => 1, 'action' => 'auth.login_failed', 'table_name' => null,
                'record_id' => null, 'status' => 'failed', 'ip_address' => '203.0.113.50',
                'user_agent' => 'python-requests/2.31', 'details' => 'Percobaan ke-' . ($i + 1), 'created_at' => $ago(90 - $i),
            ];
        }
        $attempts[] = [
            'user_id' => 4, 'email_attempted' => 'staf1.jkt@finguard.test', 'ip_address' => '203.0.113.50',
            'success' => false, 'failure_reason' => 'Akun terkunci', 'created_at' => $ago(84),
        ];
        $audit[] = [
            'user_id' => 4, 'branch_id' => 1, 'action' => 'auth.account_locked', 'table_name' => 'users',
            'record_id' => 4, 'status' => 'success', 'ip_address' => '203.0.113.50',
            'user_agent' => 'python-requests/2.31', 'details' => 'Akun terkunci setelah 5 percobaan gagal', 'created_at' => $ago(85),
        ];

        // Email tidak terdaftar + input mencurigakan (hanya disimpan sebagai teks, query berparameter)
        for ($i = 0; $i < 3; $i++) {
            $attempts[] = [
                'user_id' => null, 'email_attempted' => 'admin@finguard.test', 'ip_address' => '198.51.100.23',
                'success' => false, 'failure_reason' => 'Email tidak terdaftar', 'created_at' => $ago(200 - $i),
            ];
        }
        $attempts[] = [
            'user_id' => null, 'email_attempted' => "' OR '1'='1", 'ip_address' => '203.0.113.77',
            'success' => false, 'failure_reason' => 'Format email tidak valid', 'created_at' => $ago(150),
        ];

        // Pelanggaran hak akses yang ditolak
        $audit[] = [
            'user_id' => 6, 'branch_id' => 2, 'action' => 'transactions.view', 'table_name' => 'transactions',
            'record_id' => 1, 'status' => 'denied', 'ip_address' => '192.168.1.16', 'user_agent' => 'Mozilla/5.0',
            'details' => 'Percobaan akses data cabang lain (IDOR)', 'created_at' => $ago(120),
        ];
        $audit[] = [
            'user_id' => 6, 'branch_id' => 2, 'action' => 'users.update_role', 'table_name' => 'users',
            'record_id' => 6, 'status' => 'denied', 'ip_address' => '192.168.1.16', 'user_agent' => 'Mozilla/5.0',
            'details' => 'Percobaan mengubah role sendiri', 'created_at' => $ago(110),
        ];
        $audit[] = [
            'user_id' => 3, 'branch_id' => 1, 'action' => 'transactions.delete', 'table_name' => 'transactions',
            'record_id' => 1, 'status' => 'denied', 'ip_address' => '192.168.1.13', 'user_agent' => 'Mozilla/5.0',
            'details' => 'Transaksi tidak boleh dihapus, gunakan void', 'created_at' => $ago(60),
        ];

        DB::table('login_attempts')->insert($attempts);
        DB::table('audit_logs')->insert($audit);
    }
}
