<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

/**
 * Policy hanya memutuskan WEWENANG (role, cabang, batas nominal).
 * Pengecekan status (sudah di-approve/void atau belum) dilakukan di controller,
 * supaya klik ganda tidak tercatat sebagai "pelanggaran hak akses".
 */
class TransactionPolicy
{
    private function sameBranch(User $user, Transaction $t): bool
    {
        return (int) $user->branch_id === (int) $t->branch_id;
    }

    /** Boleh melihat satu transaksi (menolak IDOR). */
    public function view(User $user, Transaction $transaction): bool
    {
        return match ($user->role?->role_name) {
            'hq_admin'     => true,
            'branch_admin' => $this->sameBranch($user, $transaction),
            'staff'        => $this->sameBranch($user, $transaction)
                              && (int) $user->user_id === (int) $transaction->created_by,
            default        => false,
        };
    }

    /** Menyetujui: admin cabang (cabangnya) atau admin pusat (hanya nominal besar). Tidak boleh transaksi buatan sendiri. */
    public function approve(User $user, Transaction $transaction): bool
    {
        if ((int) $user->user_id === (int) $transaction->created_by) {
            return false;
        }

        return match ($user->role?->role_name) {
            'branch_admin' => $this->sameBranch($user, $transaction),
            'hq_admin'     => (float) $transaction->amount >= (float) config('finguard.hq_approval_min'),
            default        => false,
        };
    }

    /** Void: hanya admin cabang di cabang yang sama. */
    public function void(User $user, Transaction $transaction): bool
    {
        return $user->hasRole('branch_admin') && $this->sameBranch($user, $transaction);
    }
}
