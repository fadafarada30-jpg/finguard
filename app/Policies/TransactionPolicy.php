<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    /** Aturan "boleh lihat satu transaksi" (dipakai untuk menolak IDOR). */
    public function view(User $user, Transaction $transaction): bool
    {
        return match ($user->role?->role_name) {
            'hq_admin'     => true,
            'branch_admin' => (int) $user->branch_id === (int) $transaction->branch_id,
            'staff'        => (int) $user->branch_id === (int) $transaction->branch_id
                              && (int) $user->user_id === (int) $transaction->created_by,
            default        => false,
        };
    }
}
