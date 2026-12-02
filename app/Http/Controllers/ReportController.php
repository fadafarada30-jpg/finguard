<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

/**
 * Laporan bulanan dari transaksi berstatus "posted".
 * Admin cabang: otomatis hanya cabangnya (BranchScope). Admin pusat: pilih cabang atau konsolidasi semua.
 */
class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $request->validate([
            'month'     => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'branch_id' => ['nullable', 'integer'],
        ]);

        $month = $request->input('month', now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        $base = fn () => Transaction::query()
            ->where('transactions.status', 'posted')
            ->whereBetween('transactions.transaction_date', [$start->toDateString(), $end->toDateString()]);

        $branchId = null;
        $branches = collect();
        if ($user->hasRole('hq_admin')) {
            $branches = Branch::orderBy('branch_name')->get();
            $branchId = $request->filled('branch_id') ? (int) $request->input('branch_id') : null;
        }

        $byCategoryAll = $base()
            ->join('categories', 'categories.category_id', '=', 'transactions.category_id')
            ->when($branchId, fn ($q) => $q->where('transactions.branch_id', $branchId))
            ->groupBy('categories.name', 'categories.type')
            ->orderBy('categories.type')
            ->orderBy('categories.name')
            ->selectRaw('categories.name, categories.type, SUM(transactions.amount) AS total, COUNT(*) AS n')
            ->get();

        $income  = (float) $byCategoryAll->where('type', 'income')->sum('total');
        $expense = (float) $byCategoryAll->where('type', 'expense')->sum('total');

        $catPerPage = in_array((int) $request->input('cat_per_page'), [10, 25, 50], true) ? (int) $request->input('cat_per_page') : 10;
        $catPage = max(1, (int) $request->input('cat_page', 1));
        $byCategory = (new LengthAwarePaginator(
            $byCategoryAll->forPage($catPage, $catPerPage)->values(),
            $byCategoryAll->count(),
            $catPerPage,
            $catPage,
            ['path' => $request->url(), 'pageName' => 'cat_page']
        ))->withQueryString();

        $perBranchAll = collect();
        if ($user->hasRole('hq_admin') && ! $branchId) {
            $perBranchAll = $base()
                ->join('branches', 'branches.branch_id', '=', 'transactions.branch_id')
                ->groupBy('branches.branch_id', 'branches.branch_name')
                ->orderBy('branches.branch_name')
                ->selectRaw("branches.branch_name,
                    COALESCE(SUM(CASE WHEN transactions.type = 'income' THEN transactions.amount END), 0) AS income,
                    COALESCE(SUM(CASE WHEN transactions.type = 'expense' THEN transactions.amount END), 0) AS expense")
                ->get();
        }

        $branchPerPage = in_array((int) $request->input('branch_per_page'), [10, 25, 50], true) ? (int) $request->input('branch_per_page') : 10;
        $branchPage = max(1, (int) $request->input('branch_page', 1));
        $perBranch = (new LengthAwarePaginator(
            $perBranchAll->forPage($branchPage, $branchPerPage)->values(),
            $perBranchAll->count(),
            $branchPerPage,
            $branchPage,
            ['path' => $request->url(), 'pageName' => 'branch_page']
        ))->withQueryString();

        return view('reports.index', compact('month', 'branchId', 'branches', 'byCategory', 'income', 'expense', 'perBranch'));
    }
}
