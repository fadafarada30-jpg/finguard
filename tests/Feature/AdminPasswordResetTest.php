<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tes reset sandi oleh admin dan paksa ganti sandi. Jalankan di MySQL/MariaDB terpisah (finguard_test).
 * Asumsi: aturan 'manage' mengizinkan Admin Pusat -> Admin Cabang dan Admin Cabang -> Staf di cabang yang sama,
 * dan EnsureRole membalas 403 untuk peran yang salah (sama seperti DeletionRequestTest).
 */
class AdminPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private const OLD = 'Password123!';

    private User $hq;
    private User $hq2;
    private Branch $jkt;
    private Branch $bdg;
    private User $adminJkt;
    private User $staffJkt;
    private User $staffBdg;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->jkt = Branch::forceCreate(['branch_code' => 'JKT', 'branch_name' => 'Jakarta', 'is_active' => true]);
        $this->bdg = Branch::forceCreate(['branch_code' => 'BDG', 'branch_name' => 'Bandung', 'is_active' => true]);

        $this->hq       = $this->makeUser('hq_admin', null, 'hq@t.test');
        $this->hq2      = $this->makeUser('hq_admin', null, 'hq2@t.test');
        $this->adminJkt = $this->makeUser('branch_admin', $this->jkt->branch_id, 'adminjkt@t.test');
        $this->staffJkt = $this->makeUser('staff', $this->jkt->branch_id, 'staffjkt@t.test');
        $this->staffBdg = $this->makeUser('staff', $this->bdg->branch_id, 'staffbdg@t.test');
    }

    private function makeUser(string $role, ?int $branchId, string $email): User
    {
        return User::forceCreate([
            'branch_id'     => $branchId,
            'role_id'       => DB::table('roles')->where('role_name', $role)->value('role_id'),
            'name'          => $email,
            'email'         => $email,
            'password_hash' => Hash::make(self::OLD),
            'status'        => 'active',
        ]);
    }

    private function reset(User $by, User $target)
    {
        return $this->actingAs($by)->post(route('accounts.reset-password', $target->user_id));
    }

    public function test_admin_pusat_mereset_admin_cabang(): void
    {
        DB::table('sessions')->insert(['id' => 's1', 'user_id' => $this->adminJkt->user_id, 'payload' => 'x', 'last_activity' => time()]);

        $res = $this->reset($this->hq, $this->adminJkt);
        $res->assertRedirect()->assertSessionHas('temp_password');

        $temp = session('temp_password');
        $fresh = $this->adminJkt->fresh();

        $this->assertSame(12, strlen($temp));
        $this->assertTrue((bool) $fresh->must_change_password, 'wajib ganti sandi');
        $this->assertTrue(Hash::check($temp, $fresh->password_hash), 'sandi sementara berlaku');
        $this->assertFalse(Hash::check(self::OLD, $fresh->password_hash), 'sandi lama tidak berlaku');
        $this->assertDatabaseMissing('sessions', ['id' => 's1']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'users.reset_password', 'status' => 'success', 'user_id' => $this->hq->user_id, 'record_id' => $this->adminJkt->user_id]);
    }

    public function test_sandi_sementara_tidak_pernah_masuk_audit_log(): void
    {
        $this->reset($this->hq, $this->adminJkt);
        $temp = session('temp_password');

        $semua = DB::table('audit_logs')->get()->map(fn ($r) => json_encode($r))->implode(' ');
        $this->assertStringNotContainsString($temp, $semua);
    }

    public function test_admin_cabang_mereset_staf_cabangnya_tapi_tidak_staf_cabang_lain(): void
    {
        $this->reset($this->adminJkt, $this->staffJkt)->assertSessionHas('temp_password');
        $this->assertTrue((bool) $this->staffJkt->fresh()->must_change_password);

        $this->reset($this->adminJkt, $this->staffBdg)->assertForbidden();
        $this->assertFalse((bool) $this->staffBdg->fresh()->must_change_password);
        $this->assertDatabaseHas('audit_logs', ['action' => 'users.reset_password', 'status' => 'denied', 'user_id' => $this->adminJkt->user_id]);
    }

    public function test_staf_tidak_bisa_mereset_siapa_pun(): void
    {
        $this->reset($this->staffJkt, $this->adminJkt)->assertForbidden();
        $this->assertFalse((bool) $this->adminJkt->fresh()->must_change_password);
    }

    public function test_tidak_bisa_mereset_diri_sendiri_atau_admin_pusat_lain(): void
    {
        $this->reset($this->hq, $this->hq)->assertForbidden();
        $this->reset($this->hq, $this->hq2)->assertForbidden();
        $this->assertFalse((bool) $this->hq2->fresh()->must_change_password);
    }

    public function test_akun_terkunci_dibuka_saat_direset(): void
    {
        $this->staffJkt->forceFill(['status' => 'locked', 'failed_attempts' => 5, 'locked_until' => now()->addHour()])->save();

        $this->reset($this->adminJkt, $this->staffJkt);

        $fresh = $this->staffJkt->fresh();
        $this->assertSame('active', $fresh->status);
        $this->assertSame(0, (int) $fresh->failed_attempts);
        $this->assertNull($fresh->locked_until);
    }

    public function test_akun_berflag_dipaksa_ke_halaman_ganti_sandi(): void
    {
        $this->staffJkt->forceFill(['must_change_password' => true])->save();

        $this->actingAs($this->staffJkt)->get(route('dashboard'))->assertRedirect(route('account.password.edit'));
        $this->actingAs($this->staffJkt)->get(route('account.password.edit'))->assertOk();
    }

    public function test_ganti_sandi_membersihkan_flag_dan_menolak_pemakaian_ulang(): void
    {
        $this->reset($this->adminJkt, $this->staffJkt);
        $temp = session('temp_password');
        $baru = 'Zx9!kLm#Qw27';

        // sandi saat ini salah
        $this->actingAs($this->staffJkt->fresh())->post(route('account.password.update'), [
            'current_password' => 'salah', 'password' => $baru, 'password_confirmation' => $baru,
        ])->assertSessionHasErrors('current_password');

        // sandi baru sama dengan sandi sementara
        $this->actingAs($this->staffJkt->fresh())->post(route('account.password.update'), [
            'current_password' => $temp, 'password' => $temp, 'password_confirmation' => $temp,
        ])->assertSessionHasErrors('password');

        // sandi baru terlalu lemah
        $this->actingAs($this->staffJkt->fresh())->post(route('account.password.update'), [
            'current_password' => $temp, 'password' => 'pendek1', 'password_confirmation' => 'pendek1',
        ])->assertSessionHasErrors('password');
        $this->assertTrue((bool) $this->staffJkt->fresh()->must_change_password, 'masih wajib ganti');

        // berhasil
        $this->actingAs($this->staffJkt->fresh())->post(route('account.password.update'), [
            'current_password' => $temp, 'password' => $baru, 'password_confirmation' => $baru,
        ])->assertRedirect(route('dashboard'));

        $fresh = $this->staffJkt->fresh();
        $this->assertFalse((bool) $fresh->must_change_password);
        $this->assertTrue(Hash::check($baru, $fresh->password_hash));
        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.password_change', 'status' => 'success', 'user_id' => $this->staffJkt->user_id]);
    }
}
