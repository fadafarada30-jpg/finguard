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
