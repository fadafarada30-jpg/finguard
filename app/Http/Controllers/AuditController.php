<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttempt;
use Illuminate\Http\Request;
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

    public function index(Request $request): View
    {
        $logsPerPage = in_array((int) $request->input('logs_per_page'), [10, 25, 50], true) ? (int) $request->input('logs_per_page') : 10;
        $attemptsPerPage = in_array((int) $request->input('attempts_per_page'), [10, 25, 50], true) ? (int) $request->input('attempts_per_page') : 10;

        $logs = AuditLog::query()->orderByDesc('audit_log_id')->paginate($logsPerPage, ['*'], 'logs_page')->withQueryString();
        $logItems = $logs->getCollection();

        // Query builder bypasses soft-delete scope so deleted actors remain readable.
        $pelaku = DB::table('users')
            ->leftJoin('roles', 'roles.role_id', '=', 'users.role_id')
            ->whereIn('users.user_id', $logItems->pluck('user_id')->filter()->unique()->all())
            ->get(['users.user_id', 'users.name', 'users.deleted_at', 'roles.role_name'])
            ->keyBy('user_id');

        $idOf = fn (string $table) => $logItems->where('table_name', $table)->pluck('record_id')->filter()->unique()->all();
        $namaCabang = DB::table('branches')->whereIn('branch_id', $idOf('branches'))->pluck('branch_name', 'branch_id');
        $namaAkun   = DB::table('users')->whereIn('user_id', $idOf('users'))->pluck('name', 'user_id');

        $rows = $logItems->map(function ($l) use ($pelaku, $namaCabang, $namaAkun) {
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
            'logs'     => $logs,
            'attempts' => LoginAttempt::query()->orderByDesc('login_attempt_id')->paginate($attemptsPerPage, ['*'], 'attempts_page')->withQueryString(),
        ]);
    }
}
