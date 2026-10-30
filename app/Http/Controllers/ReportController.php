<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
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

        $byCategory = $base()
            ->join('categories', 'categories.category_id', '=', 'transactions.category_id')
            ->when($branchId, fn ($q) => $q->where('transactions.branch_id', $branchId))
            ->groupBy('categories.name', 'categories.type')
            ->orderBy('categories.type')
            ->orderBy('categories.name')
            ->selectRaw('categories.name, categories.type, SUM(transactions.amount) AS total, COUNT(*) AS n')
            ->get();

        $income  = (float) $byCategory->where('type', 'income')->sum('total');
        $expense = (float) $byCategory->where('type', 'expense')->sum('total');

        $perBranch = collect();
        if ($user->hasRole('hq_admin') && ! $branchId) {
            $perBranch = $base()
                ->join('branches', 'branches.branch_id', '=', 'transactions.branch_id')
                ->groupBy('branches.branch_id', 'branches.branch_name')
                ->orderBy('branches.branch_name')
                ->selectRaw("branches.branch_name,
                    COALESCE(SUM(CASE WHEN transactions.type = 'income' THEN transactions.amount END), 0) AS income,
                    COALESCE(SUM(CASE WHEN transactions.type = 'expense' THEN transactions.amount END), 0) AS expense")
                ->get();
        }

        return view('reports.index', compact('month', 'branchId', 'branches', 'byCategory', 'income', 'expense', 'perBranch'));
    }
}
