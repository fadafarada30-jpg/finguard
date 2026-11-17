<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tes alur hapus dua pihak. WAJIB dijalankan di MySQL/MariaDB (bukan SQLite), karena CHECK dan trigger
 * ikut diuji. Pakai database terpisah, mis. finguard_test (lihat CARA-PASANG.txt).
 */
class DeletionRequestTest extends TestCase
{
    use RefreshDatabase;

    private User $hq1;
    private User $hq2;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->hq1 = $this->makeUser('hq_admin', null, 'hq1@t.test');
        $this->hq2 = $this->makeUser('hq_admin', null, 'hq2@t.test');
    }

    private function makeUser(string $role, ?int $branchId, string $email): User
    {
        return User::forceCreate([
            'branch_id'     => $branchId,
            'role_id'       => DB::table('roles')->where('role_name', $role)->value('role_id'),
            'name'          => $email,
            'email'         => $email,
            'password_hash' => Hash::make('Password123!'),
            'status'        => 'active',
        ]);
    }

    private function makeBranch(string $code): Branch
    {
        return Branch::forceCreate(['branch_code' => $code, 'branch_name' => 'Cabang ' . $code, 'is_active' => true]);
    }

    private function requestDelete(User $by, string $type, int $id, string $reason = 'salah input data')
    {
        return $this->actingAs($by)->post(route('deletion-requests.store'), [
            'entity_type' => $type, 'entity_id' => $id, 'reason' => $reason,
        ]);
    }

    /** Buat satu transaksi valid (lewat trigger) di cabang tertentu. */
    private function makeTransaction(Branch $branch, User $staff): int
    {
        $cat = DB::table('categories')->insertGetId(['branch_id' => null, 'name' => 'Penjualan', 'type' => 'income']);

        return DB::table('transactions')->insertGetId([
            'branch_id' => $branch->branch_id, 'created_by' => $staff->user_id, 'category_id' => $cat,
            'type' => 'income', 'amount' => 1000, 'transaction_date' => now()->toDateString(), 'status' => 'posted',
        ]);
    }

    public function test_hq_admin_lain_menyetujui_dan_cabang_di_soft_delete(): void
    {
        $branch = $this->makeBranch('MLG');

        $this->requestDelete($this->hq1, 'branch', $branch->branch_id)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('deletion_requests', ['entity_id' => $branch->branch_id, 'status' => 'pending', 'requested_by' => $this->hq1->user_id]);

        $req = DB::table('deletion_requests')->first();
        $this->actingAs($this->hq2)->post(route('deletion-requests.approve', $req->request_id))->assertRedirect();

        $this->assertNull(Branch::find($branch->branch_id), 'cabang hilang dari query biasa');
        $this->assertNotNull(Branch::withTrashed()->find($branch->branch_id)->deleted_at, 'barisnya tetap ada');
        $this->assertDatabaseHas('deletion_requests', ['request_id' => $req->request_id, 'status' => 'approved', 'decided_by' => $this->hq2->user_id]);
    }

    public function test_pengaju_tidak_bisa_menyetujui_sendiri_dan_tercatat_denied(): void
    {
        $branch = $this->makeBranch('MLG');
        $this->requestDelete($this->hq1, 'branch', $branch->branch_id);
        $req = DB::table('deletion_requests')->first();

        $this->actingAs($this->hq1)->post(route('deletion-requests.approve', $req->request_id))->assertForbidden();

        $this->assertDatabaseHas('deletion_requests', ['request_id' => $req->request_id, 'status' => 'pending']);
        $this->assertNotNull(Branch::find($branch->branch_id));
        $this->assertDatabaseHas('audit_logs', ['action' => 'deletions.self_decision', 'status' => 'denied', 'user_id' => $this->hq1->user_id]);
    }

    public function test_database_menolak_pengaju_sebagai_pemutus_walau_aplikasi_dilewati(): void
    {
        $branch = $this->makeBranch('MLG');
        $this->requestDelete($this->hq1, 'branch', $branch->branch_id);

        $this->expectException(QueryException::class);
        DB::table('deletion_requests')->update(['status' => 'approved', 'decided_by' => $this->hq1->user_id, 'decided_at' => now()]);
    }

    public function test_peran_selain_admin_pusat_ditolak_di_semua_endpoint(): void
    {
        $branch = $this->makeBranch('JKT');
        $this->requestDelete($this->hq1, 'branch', $this->makeBranch('MLG')->branch_id);
        $req = DB::table('deletion_requests')->first();

        $others = [
            'staff'        => $this->makeUser('staff', $branch->branch_id, 's@t.test'),
            'branch_admin' => $this->makeUser('branch_admin', $branch->branch_id, 'b@t.test'),
            'auditor'      => $this->makeUser('auditor', null, 'a@t.test'),
        ];

        foreach ($others as $role => $user) {
            $this->actingAs($user)->get(route('deletion-requests.index'))->assertForbidden();
            $this->actingAs($user)->post(route('deletion-requests.store'), ['entity_type' => 'branch', 'entity_id' => $branch->branch_id, 'reason' => 'coba coba'])->assertForbidden();
            $this->actingAs($user)->post(route('deletion-requests.approve', $req->request_id))->assertForbidden();
        }

        $this->assertDatabaseHas('deletion_requests', ['request_id' => $req->request_id, 'status' => 'pending']);
    }

    public function test_cabang_yang_masih_punya_pengguna_tidak_bisa_diajukan(): void
    {
        $branch = $this->makeBranch('JKT');
        $this->makeUser('staff', $branch->branch_id, 's@t.test');

        $this->requestDelete($this->hq1, 'branch', $branch->branch_id)->assertSessionHasErrors('delete');
        $this->assertDatabaseCount('deletion_requests', 0);
    }

    public function test_cabang_yang_punya_transaksi_tidak_bisa_diajukan(): void
    {
        $branch = $this->makeBranch('JKT');
        $staff = $this->makeUser('staff', $branch->branch_id, 's@t.test');
        $this->makeTransaction($branch, $staff);
        $staff->delete(); // penggunanya sudah dihapus lunak, tinggal riwayat transaksi

        $this->requestDelete($this->hq1, 'branch', $branch->branch_id)->assertSessionHasErrors('delete');
    }

    public function test_admin_cabang_yang_tercatat_di_transaksi_tidak_bisa_diajukan(): void
    {
        $branch = $this->makeBranch('JKT');
        $staff = $this->makeUser('staff', $branch->branch_id, 's@t.test');
        $admin = $this->makeUser('branch_admin', $branch->branch_id, 'b@t.test');
        $trx = $this->makeTransaction($branch, $staff);
        DB::table('transactions')->where('transaction_id', $trx)->update(['approved_by' => $admin->user_id, 'approved_at' => now()]);

        $this->requestDelete($this->hq1, 'branch_admin', $admin->user_id)->assertSessionHasErrors('delete');
    }

    public function test_permintaan_ganda_untuk_data_yang_sama_ditolak(): void
    {
        $branch = $this->makeBranch('MLG');
        $this->requestDelete($this->hq1, 'branch', $branch->branch_id)->assertSessionHasNoErrors();
        $this->requestDelete($this->hq2, 'branch', $branch->branch_id)->assertSessionHasErrors('delete');
        $this->assertDatabaseCount('deletion_requests', 1);
    }

    public function test_menolak_permintaan_tidak_menghapus_apa_apa(): void
    {
        $branch = $this->makeBranch('MLG');
        $this->requestDelete($this->hq1, 'branch', $branch->branch_id);
        $req = DB::table('deletion_requests')->first();

        $this->actingAs($this->hq2)->post(route('deletion-requests.reject', $req->request_id), ['note' => 'masih dipakai'])->assertRedirect();

        $this->assertNotNull(Branch::find($branch->branch_id));
        $this->assertDatabaseHas('deletion_requests', ['request_id' => $req->request_id, 'status' => 'rejected', 'decision_note' => 'masih dipakai']);
    }

    public function test_admin_cabang_terhapus_tidak_ditemukan_tapi_audit_log_tetap_menunjuk_dia(): void
    {
        $branch = $this->makeBranch('MLG');
        $admin = $this->makeUser('branch_admin', $branch->branch_id, 'jaki@t.test');
        AuditLog::record('auth.login', 'success', null, null, null, $admin);

        $this->requestDelete($this->hq1, 'branch_admin', $admin->user_id)->assertSessionHasNoErrors();
        $req = DB::table('deletion_requests')->first();
        $this->actingAs($this->hq2)->post(route('deletion-requests.approve', $req->request_id))->assertRedirect();

        $this->assertNull(User::find($admin->user_id), 'akun tidak bisa dicari lagi, jadi tidak bisa login');
        $this->assertNotNull(User::withTrashed()->find($admin->user_id));
        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.login', 'user_id' => $admin->user_id]);
    }

    public function test_permintaan_yang_sudah_diputuskan_tidak_bisa_diubah_di_database(): void
    {
        $branch = $this->makeBranch('MLG');
        $this->requestDelete($this->hq1, 'branch', $branch->branch_id);
        $req = DB::table('deletion_requests')->first();
        $this->actingAs($this->hq2)->post(route('deletion-requests.reject', $req->request_id));

        $this->expectException(QueryException::class);
        DB::table('deletion_requests')->where('request_id', $req->request_id)->update(['status' => 'approved']);
    }
}
