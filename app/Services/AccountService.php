<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Satu-satunya tempat akun dibuat/diaktifkan/dinonaktifkan.
 * Role dan cabang SELALU ditentukan di sini (dari konteks), tidak pernah dari input form,
 * jadi tidak ada jalan untuk eskalasi hak akses lewat form.
 */
class AccountService
{
    public function create(User $actor, string $roleName, int $branchId, array $data): User
    {
        $roleId = Role::where('role_name', $roleName)->value('role_id');

        $user = DB::transaction(function () use ($roleId, $branchId, $data) {
            $hash = Hash::make($data['password']);

            $user = new User();
            $user->forceFill([
                'branch_id'     => $branchId,
                'role_id'       => $roleId,
                'name'          => $data['name'],
                'email'         => Str::lower($data['email']),
                'password_hash' => $hash,
                'status'        => 'active',
            ])->save();

            DB::table('password_history')->insert(['user_id' => $user->user_id, 'password_hash' => $hash]);

            return $user;
        });

        AuditLog::record('users.create', 'success', 'users', $user->user_id, 'Akun ' . $roleName . ' dibuat', $actor);

        return $user;
    }

    /**
     * Admin membuat sandi sementara untuk akun di bawahnya. Hanya Admin Pusat -> Admin Cabang dan
     * Admin Cabang -> Staf (aturan 'manage'). Sandi tidak pernah ditulis ke audit log.
     * Return sandi sementara, untuk ditampilkan satu kali ke admin yang mereset.
     */
    public function resetPassword(User $actor, User $target): string
    {
        $target->loadMissing('role');

        $boleh = $actor->user_id !== $target->user_id
            && in_array($target->role?->role_name, ['branch_admin', 'staff'], true)
            && Gate::forUser($actor)->allows('manage', $target);

        if (! $boleh) {
            AuditLog::record('users.reset_password', 'denied', 'users', $target->user_id, 'Percobaan mereset sandi di luar hak akses', $actor);
            abort(403, 'Anda tidak berhak mereset sandi akun ini.');
        }

        $temp = $this->temporaryPassword();

        DB::transaction(function () use ($target, $temp) {
            $hash = Hash::make($temp);

            $target->forceFill([
                'password_hash'        => $hash,
                'must_change_password' => true,
                'failed_attempts'      => 0,
                'locked_until'         => null,
                'status'               => $target->status === 'locked' ? 'active' : $target->status,
            ])->save();

            DB::table('password_history')->insert(['user_id' => $target->user_id, 'password_hash' => $hash]);
            DB::table('sessions')->where('user_id', $target->user_id)->delete();
            DB::table('password_reset_tokens')->where('email', $target->email)->delete();
        });

        AuditLog::record('users.reset_password', 'success', 'users', $target->user_id, 'Sandi sementara dibuat, wajib diganti saat login berikutnya', $actor);

        return $temp;
    }

    /** 12 karakter, selalu memuat huruf besar, huruf kecil, angka, simbol. Tanpa karakter yang mudah tertukar (O/0, l/1). */
    private function temporaryPassword(): string
    {
        $set = ['ABCDEFGHJKLMNPQRSTUVWXYZ', 'abcdefghijkmnpqrstuvwxyz', '23456789', '!@#$%&*?'];
        $all = implode('', $set);

        $chars = [];
        foreach ($set as $group) {
            $chars[] = $group[random_int(0, strlen($group) - 1)];
        }
        while (count($chars) < 12) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
    }

    /** Balik status aktif <-> nonaktif. Return status baru. */
    public function toggle(User $actor, User $target): string
    {
        if (! Gate::forUser($actor)->allows('manage', $target)) {
            AuditLog::record('users.toggle', 'denied', 'users', $target->user_id, 'Percobaan mengelola akun di luar hak akses', $actor);
            abort(403, 'Anda tidak berhak mengelola akun ini.');
        }

        $new = $target->status === 'active' ? 'inactive' : 'active';

        $target->forceFill(
            $new === 'active'
                ? ['status' => 'active', 'failed_attempts' => 0, 'locked_until' => null]
                : ['status' => 'inactive']
        )->save();

        if ($new === 'inactive') {
            // Putuskan semua sesi aktif akun tersebut.
            DB::table('sessions')->where('user_id', $target->user_id)->delete();
        }

        AuditLog::record('users.' . ($new === 'active' ? 'activate' : 'deactivate'), 'success', 'users', $target->user_id, null, $actor);

        return $new;
    }
}
