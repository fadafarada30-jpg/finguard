<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttempt;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const SUMS = "COALESCE(SUM(CASE WHEN transactions.type = 'income' THEN transactions.amount END), 0) AS income, "
                       . "COALESCE(SUM(CASE WHEN transactions.type = 'expense' THEN transactions.amount END), 0) AS expense";

    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('role', 'branch');
        $data = ['user' => $user];

        if ($user->hasRole('auditor')) {
            // Auditor hanya melihat data keamanan, tidak pernah menyentuh tabel transaksi.
            $since = now()->subDay();
            $data['failedLogins']   = LoginAttempt::where('success', false)->where('created_at', '>=', $since)->count();
            $data['deniedAccess']   = AuditLog::where('status', 'denied')->where('created_at', '>=', $since)->count();
            $data['lockedAccounts'] = User::where('locked_until', '>', now())->count();

            return view('dashboard', $data);
        }

        // BranchScope otomatis membatasi hasil sesuai role & cabang.
        $sums = Transaction::query()->where('transactions.status', 'posted')->selectRaw(self::SUMS)->first();
        $data['income']  = (float) ($sums->income ?? 0);
        $data['expense'] = (float) ($sums->expense ?? 0);
        $pendingQuery = Transaction::query()->where('transactions.status', 'pending_approval');
        if ($user->hasRole('hq_admin')) {
            // Aturan yang sama dengan ApprovalController::index: Admin Pusat hanya memutuskan nominal di atas batas.
            // Sisanya menunggu Admin Cabang, jadi dihitung terpisah dan tidak masuk antrean Admin Pusat.
            $min = config('finguard.hq_approval_min');
            $data['pending']       = (clone $pendingQuery)->where('transactions.amount', '>=', $min)->count();
            $data['pendingBranch'] = (clone $pendingQuery)->where('transactions.amount', '<', $min)->count();
        } else {
            $data['pending'] = $pendingQuery->count();
        }

        if ($user->hasRole('hq_admin')) {
            $perBranchAll = Transaction::query()
                ->join('branches', 'branches.branch_id', '=', 'transactions.branch_id')
                ->where('transactions.status', 'posted')
                ->groupBy('branches.branch_id', 'branches.branch_name')
                ->orderBy('branches.branch_name')
                ->selectRaw('branches.branch_name, ' . self::SUMS)
                ->get();

            $perPage = in_array((int) $request->input('per_page'), [10, 25, 50], true) ? (int) $request->input('per_page') : 10;
            $page = max(1, (int) $request->input('page', 1));

            $data['perBranch'] = $perBranchAll;
            $data['perBranchTable'] = (new LengthAwarePaginator(
                $perBranchAll->forPage($page, $perPage)->values(),
                $perBranchAll->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'pageName' => 'page']
            ))->withQueryString();
        }

        return view('dashboard', $data);
    }
}
