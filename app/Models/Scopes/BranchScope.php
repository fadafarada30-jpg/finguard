<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Pembatasan data transaksi per role:
 *  - staff         : hanya buatan sendiri, di cabangnya
 *  - branch_admin  : semua transaksi di cabangnya
 *  - hq_admin      : semua cabang (read-only, ditegakkan di controller/policy/DB)
 *  - auditor/lain  : tidak ada data transaksi sama sekali
 * Tanpa user login (mis. CLI/tinker) hasilnya kosong; gunakan withoutGlobalScopes() bila perlu.
 */
class BranchScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();
        $table = $model->getTable();

        if (! $user) {
            $builder->whereRaw('1 = 0');
            return;
        }

        switch ($user->role?->role_name) {
            case 'hq_admin':
                break;
            case 'branch_admin':
                $builder->where("$table.branch_id", $user->branch_id);
                break;
            case 'staff':
                $builder->where("$table.branch_id", $user->branch_id)
                        ->where("$table.created_by", $user->user_id);
                break;
            default:
                $builder->whereRaw('1 = 0');
        }
    }
}
