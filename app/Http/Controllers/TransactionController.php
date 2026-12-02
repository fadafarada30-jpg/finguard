<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRule;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50], true) ? (int) $request->input('per_page') : 10;

        // BranchScope restricts rows to the user's allowed branch.
        $transactions = Transaction::query()
            ->with(['category', 'creator', 'branch'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_id')
            ->paginate($perPage)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function show(int $id): View
    {
        // Sengaja tanpa scope: supaya akses ke data cabang lain ditolak lewat policy dan TERCATAT (bukan sekadar 404).
        $transaction = Transaction::withoutGlobalScopes()
            ->with(['category', 'creator', 'branch'])
            ->findOrFail($id);

        if (! Gate::allows('view', $transaction)) {
            AuditLog::record(
                action: 'transactions.view',
                status: 'denied',
                table: 'transactions',
                recordId: $id,
                details: 'Percobaan akses transaksi di luar hak akses (IDOR)',
            );
            abort(403, 'Anda tidak berhak melihat transaksi ini.');
        }

        // Nama dan peran penyetuju/pembatal untuk riwayat (query langsung: tetap terbaca walau akunnya sudah dihapus lunak).
        $ids = array_values(array_filter([$transaction->approved_by, $transaction->voided_by]));
        $actors = [];
        if ($ids) {
            $rows = DB::table('users')
                ->join('roles', 'roles.role_id', '=', 'users.role_id')
                ->whereIn('users.user_id', $ids)
                ->get(['users.user_id', 'users.name', 'roles.role_name']);
            foreach ($rows as $r) {
                $actors[$r->user_id] = ['name' => $r->name, 'role' => $r->role_name];
            }
        }

        return view('transactions.show', [
            'transaction' => $transaction,
            'actors'      => $actors,
            'hqMin'       => config('finguard.hq_approval_min'),
        ]);
    }

    public function create(Request $request): View
    {
        $categories = Category::availableFor($request->user()->branch_id)->orderBy('type')->orderBy('name')->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'category_id'      => ['required', 'integer'],
            'amount'           => ['required', 'numeric', 'min:1', 'max:9999999999999'],
            'description'      => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        // Kategori harus global atau milik cabang user; tipe transaksi DIAMBIL dari kategori, bukan dari form.
        $category = Category::availableFor($user->branch_id)->where('category_id', $data['category_id'])->first();
        if (! $category) {
            return back()->withErrors(['category_id' => 'Kategori tidak valid.'])->withInput();
        }

        $threshold = ApprovalRule::where('branch_id', $user->branch_id)->value('amount_threshold');
        $status = ($threshold !== null && (float) $data['amount'] >= (float) $threshold)
            ? 'pending_approval' : 'posted';

        try {
            $transaction = Transaction::create([
                'branch_id'        => $user->branch_id, // dari akun, tidak pernah dari form
                'created_by'       => $user->user_id,
                'category_id'      => $category->category_id,
                'type'             => $category->type,
                'amount'           => $data['amount'],
                'description'      => $data['description'] ?? null,
                'transaction_date' => $data['transaction_date'],
                'status'           => $status,
            ]);
        } catch (QueryException $e) {
            AuditLog::record('transactions.create', 'failed', 'transactions', null, 'Ditolak oleh database');
            return back()->withErrors(['amount' => 'Transaksi ditolak oleh aturan database.'])->withInput();
        }

        // Catatan: nominal sengaja TIDAK ditulis ke audit log.
        AuditLog::record('transactions.create', 'success', 'transactions', $transaction->transaction_id, $status);

        return redirect()->route('transactions.index')->with('status',
            $status === 'pending_approval' ? 'Transaksi tersimpan dan menunggu persetujuan.' : 'Transaksi tersimpan.');
    }
}
