<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttempt;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuditController extends Controller
{
    private const AKSI = [
        'auth.login'              => 'Login berhasil',
        'auth.login_failed'       => 'Login gagal',
        'auth.logout'             => 'Logout',
        'deletions.request'       => 'Mengajukan permintaan hapus',
        'deletions.approve'       => 'Menyetujui permintaan hapus',
        'deletions.reject'        => 'Menolak permintaan hapus',
        'deletions.self_decision' => 'Mencoba memutuskan permintaannya sendiri',
        'branches.delete'         => 'Menghapus cabang',
        'branches.update'         => 'Mengubah data cabang',
        'users.delete'            => 'Menghapus akun',
        'users.update'            => 'Mengubah data akun',
        'users.toggle'            => 'Mengaktifkan atau menonaktifkan akun',
    ];

    private const PERAN = [
        'hq_admin'     => 'Admin Pusat',
        'branch_admin' => 'Admin Cabang',
        'staff'        => 'Staf',
        'auditor'      => 'Auditor',
    ];

    private const STATUS = [
        'success' => 'berhasil',
        'failed'  => 'gagal',
        'denied'  => 'ditolak',
    ];

    private const OBJEK = [
        'branches'          => 'Cabang',
        'users'             => 'Akun',
        'deletion_requests' => 'Permintaan hapus',
        'transactions'      => 'Transaksi',
    ];

    public function index(): View
    {
        $logs = AuditLog::query()->orderByDesc('audit_log_id')->limit(100)->get();

        // Lewat query builder, bukan model, supaya akun yang sudah dihapus (soft delete) tetap terbaca.
        $pelaku = DB::table('users')
            ->leftJoin('roles', 'roles.role_id', '=', 'users.role_id')
            ->whereIn('users.user_id', $logs->pluck('user_id')->filter()->unique()->all())
            ->get(['users.user_id', 'users.name', 'users.deleted_at', 'roles.role_name'])
            ->keyBy('user_id');

        $idOf = fn (string $table) => $logs->where('table_name', $table)->pluck('record_id')->filter()->unique()->all();
        $namaCabang = DB::table('branches')->whereIn('branch_id', $idOf('branches'))->pluck('branch_name', 'branch_id');
        $namaAkun   = DB::table('users')->whereIn('user_id', $idOf('users'))->pluck('name', 'user_id');

        $rows = $logs->map(function ($l) use ($pelaku, $namaCabang, $namaAkun) {
            $p = $l->user_id ? $pelaku->get($l->user_id) : null;

            $objek = null;
            if ($l->table_name) {
                $label = self::OBJEK[$l->table_name] ?? $l->table_name;
                $nama = match ($l->table_name) {
                    'branches' => $namaCabang->get($l->record_id),
                    'users'    => $namaAkun->get($l->record_id),
                    default    => null,
                };
                $objek = $label . ' #' . $l->record_id . ($nama ? ' (' . $nama . ')' : '');
            }

            return [
                'waktu'      => $l->created_at->format('d/m/Y H:i:s'),
                'nama'       => $p ? $p->name : null,
                'peran'      => $p ? (self::PERAN[$p->role_name] ?? $p->role_name) : null,
                'dihapus'    => $p && $p->deleted_at !== null,
                'aksi'       => self::AKSI[$l->action] ?? $l->action,
                'kode'       => $l->action,
                'objek'      => $objek,
                'status'     => $l->status,
                'statusText' => self::STATUS[$l->status] ?? $l->status,
                'ip'         => $l->ip_address,
                'detail'     => $l->details,
            ];
        });

        return view('audit.index', [
            'rows'     => $rows,
            'attempts' => LoginAttempt::query()->orderByDesc('login_attempt_id')->limit(100)->get(),
        ]);
    }
}
