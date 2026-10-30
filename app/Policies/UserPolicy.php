<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Siapa boleh mengelola (aktif/nonaktifkan) akun siapa:
     *  - admin cabang -> staf di cabangnya
     *  - admin pusat  -> admin cabang
     * Tidak ada yang boleh mengelola akunnya sendiri, dan tidak ada fitur ubah role sama sekali.
     */
    public function manage(User $actor, User $target): bool
    {
        if ((int) $actor->user_id === (int) $target->user_id) {
            return false;
        }

        return match ($actor->role?->role_name) {
            'branch_admin' => $target->hasRole('staff') && (int) $actor->branch_id === (int) $target->branch_id,
            'hq_admin'     => $target->hasRole('branch_admin'),
            default        => false,
        };
    }
}
