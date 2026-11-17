<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\DeletionRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat penghapusan cabang dan admin cabang diajukan dan diputuskan.
 * Dua pihak: pengaju dan pemutus harus admin pusat yang BERBEDA (dicek di sini, dan dipaksa lagi oleh database).
 * Penghapusan selalu soft delete supaya audit log dan transaksi tidak kehilangan rujukan.
 */
class DeletionService
{
    public const BRANCH = 'branch';
    public const BRANCH_ADMIN = 'branch_admin';

    /** Alasan data tidak boleh dihapus, atau null kalau boleh. */
    public function ineligibleReason(string $type, int $id): ?string
    {
        if ($type === self::BRANCH) {
            if (! Branch::whereKey($id)->exists()) {
                return 'Cabang tidak ditemukan.';
            }
            if (User::where('branch_id', $id)->exists()) {
                return 'Cabang masih punya pengguna. Hapus penggunanya dulu, atau nonaktifkan cabang.';
            }
            if (DB::table('transactions')->where('branch_id', $id)->exists()) {
                return 'Cabang sudah punya transaksi. Riwayat keuangan harus tetap ada, jadi nonaktifkan saja.';
            }

            return null;
        }

        if ($type === self::BRANCH_ADMIN) {
            $isAdmin = User::whereKey($id)->whereHas('role', fn ($q) => $q->where('role_name', 'branch_admin'))->exists();
            if (! $isAdmin) {
                return 'Admin cabang tidak ditemukan.';
            }
            if (in_array($id, $this->adminIdsWithTransactions(), true)) {
                return 'Admin ini tercatat pada transaksi (membuat, menyetujui, atau membatalkan). Nonaktifkan saja.';
            }

            return null;
        }

        return 'Jenis data tidak dikenal.';
    }

    /** @return int[] */
    public function branchIdsWithTransactions(): array
    {
        return DB::table('transactions')->distinct()->pluck('branch_id')->map(fn ($v) => (int) $v)->all();
    }

    /** @return int[] */
    public function adminIdsWithTransactions(): array
    {
        return collect()
            ->merge(DB::table('transactions')->distinct()->pluck('created_by'))
            ->merge(DB::table('transactions')->whereNotNull('approved_by')->distinct()->pluck('approved_by'))
            ->merge(DB::table('transactions')->whereNotNull('voided_by')->distinct()->pluck('voided_by'))
            ->map(fn ($v) => (int) $v)->unique()->values()->all();
    }

    /** @return int[] id entitas yang sedang punya permintaan menunggu */
    public function pendingEntityIds(string $type): array
    {
        return DeletionRequest::where('entity_type', $type)->where('status', 'pending')
            ->pluck('entity_id')->map(fn ($v) => (int) $v)->all();
    }

    public function request(User $actor, string $type, int $id, string $reason): DeletionRequest
    {
        if ($why = $this->ineligibleReason($type, $id)) {
            AuditLog::record('deletions.request', 'failed', 'deletion_requests', null, $why, $actor);
            throw ValidationException::withMessages(['delete' => $why]);
        }

        $req = DB::transaction(function () use ($actor, $type, $id, $reason) {
            $already = DeletionRequest::where('entity_type', $type)->where('entity_id', $id)
                ->where('status', 'pending')->lockForUpdate()->exists();
            if ($already) {
                throw ValidationException::withMessages(['delete' => 'Sudah ada permintaan hapus yang menunggu untuk data ini.']);
            }

            return DeletionRequest::create([
                'entity_type'  => $type,
                'entity_id'    => $id,
                'requested_by' => $actor->user_id,
                'reason'       => $reason,
                'status'       => 'pending',
            ]);
        });

        AuditLog::record('deletions.request', 'success', 'deletion_requests', $req->request_id, "Mengajukan hapus {$type} #{$id}", $actor);

        return $req;
    }

    public function decide(User $actor, DeletionRequest $req, bool $approve, ?string $note = null): void
    {
        // Pemisahan tugas: pengaju tidak boleh memutuskan permintaannya sendiri.
        if ((int) $req->requested_by === (int) $actor->user_id) {
            AuditLog::record('deletions.self_decision', 'denied', 'deletion_requests', $req->request_id, 'Pengaju mencoba memutuskan permintaannya sendiri', $actor);
            abort(403, 'Anda tidak boleh memutuskan permintaan yang Anda ajukan sendiri.');
        }

        DB::transaction(function () use ($actor, $req, $approve, $note) {
            $fresh = DeletionRequest::whereKey($req->request_id)->lockForUpdate()->firstOrFail();
            if ($fresh->status !== 'pending') {
                throw ValidationException::withMessages(['delete' => 'Permintaan ini sudah diputuskan.']);
            }

            if ($approve) {
                // Keadaan bisa berubah sejak diajukan (mis. cabang sudah dapat transaksi), jadi cek lagi.
                if ($why = $this->ineligibleReason($fresh->entity_type, (int) $fresh->entity_id)) {
                    throw ValidationException::withMessages(['delete' => 'Tidak bisa disetujui: ' . $why]);
                }
                $this->softDelete($fresh->entity_type, (int) $fresh->entity_id);
            }

            $fresh->forceFill([
                'status'        => $approve ? 'approved' : 'rejected',
                'decided_by'    => $actor->user_id,
                'decided_at'    => now(),
                'decision_note' => $note,
            ])->save();
        });

        AuditLog::record($approve ? 'deletions.approve' : 'deletions.reject', 'success', 'deletion_requests', $req->request_id, null, $actor);
        if ($approve) {
            $table = $req->entity_type === self::BRANCH ? 'branches' : 'users';
            AuditLog::record($table . '.delete', 'success', $table, (int) $req->entity_id, 'Soft delete atas persetujuan admin pusat', $actor);
        }
    }

    private function softDelete(string $type, int $id): void
    {
        if ($type === self::BRANCH) {
            $branch = Branch::findOrFail($id);
            $branch->is_active = false;
            $branch->save();
            $branch->delete();

            return;
        }

        $user = User::findOrFail($id);
        $user->forceFill(['status' => 'inactive'])->save();
        DB::table('sessions')->where('user_id', $id)->delete();
        $user->delete();
    }
}
