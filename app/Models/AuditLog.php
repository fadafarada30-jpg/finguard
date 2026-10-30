<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'audit_log_id';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    /**
     * Catat aktivitas penting.
     * ATURAN: $details TIDAK BOLEH berisi nominal/deskripsi transaksi
     * (auditor tidak boleh melihat data keuangan).
     */
    public static function record(
        string $action,
        string $status = 'success',
        ?string $table = null,
        ?int $recordId = null,
        ?string $details = null,
        ?User $user = null,
    ): void {
        $user ??= auth()->user();

        static::create([
            'user_id'    => $user?->user_id,
            'branch_id'  => $user?->branch_id,
            'action'     => $action,
            'table_name' => $table,
            'record_id'  => $recordId,
            'status'     => $status,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 500),
            'details'    => $details,
        ]);
    }
}
