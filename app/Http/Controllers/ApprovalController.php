<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Transaction;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    /** Daftar transaksi yang menunggu persetujuan (BranchScope membatasi sesuai cabang). */
    public function index(Request $request): View
    {
        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50], true) ? (int) $request->input('per_page') : 10;

        $query = Transaction::query()
            ->with(['category', 'creator', 'branch'])
            ->where('transactions.status', 'pending_approval');

        if ($request->user()->hasRole('hq_admin')) {
            $query->where('transactions.amount', '>=', config('finguard.hq_approval_min'));
        }

        return view('approvals.index', [
            'items'  => $query->orderBy('transaction_date')->orderBy('transaction_id')->paginate($perPage)->withQueryString(),
            'hqMin'  => config('finguard.hq_approval_min'),
        ]);
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();

        $transaction = Transaction::withoutGlobalScopes()->findOrFail($id);
        $this->authorizeOrLog('approve', $transaction, 'transactions.approve');

        try {
            DB::transaction(function () use ($id, $user) {
                $t = Transaction::withoutGlobalScopes()->lockForUpdate()->findOrFail($id);

                if ($t->status !== 'pending_approval') {
                    throw new \DomainException('Transaksi ini sudah diproses.');
                }

                $t->forceFill([
                    'status'      => 'posted',
                    'approved_by' => $user->user_id,
                    'approved_at' => now(),
                ])->save();
            });
        } catch (\DomainException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        } catch (QueryException $e) {
            AuditLog::record('transactions.approve', 'failed', 'transactions', $id, 'Ditolak oleh database');
            return back()->withErrors(['action' => 'Aksi ditolak oleh aturan database.']);
        }

        AuditLog::record('transactions.approve', 'success', 'transactions', $id);

        return redirect()->route('approvals.index')->with('status', 'Transaksi disetujui.');
    }

    public function void(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();

        $transaction = Transaction::withoutGlobalScopes()->findOrFail($id);
        $this->authorizeOrLog('void', $transaction, 'transactions.void');

        $data = $request->validate([
            'void_reason' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($id, $user, $data) {
                $t = Transaction::withoutGlobalScopes()->lockForUpdate()->findOrFail($id);

                if ($t->status === 'voided') {
                    throw new \DomainException('Transaksi ini sudah di-void.');
                }

                $t->forceFill([
                    'status'      => 'voided',
                    'voided_by'   => $user->user_id,
                    'voided_at'   => now(),
                    'void_reason' => $data['void_reason'],
                ])->save();
            });
        } catch (\DomainException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        } catch (QueryException $e) {
            AuditLog::record('transactions.void', 'failed', 'transactions', $id, 'Ditolak oleh database');
            return back()->withErrors(['action' => 'Aksi ditolak oleh aturan database.']);
        }

        // Alasan void sengaja tidak ditulis ke audit log (teks bebas bisa memuat data keuangan).
        AuditLog::record('transactions.void', 'success', 'transactions', $id);

        return redirect()->route('transactions.show', $id)->with('status', 'Transaksi di-void.');
    }

    private function authorizeOrLog(string $ability, Transaction $transaction, string $action): void
    {
        if (! Gate::allows($ability, $transaction)) {
            AuditLog::record($action, 'denied', 'transactions', $transaction->transaction_id, 'Aksi di luar hak akses');
            abort(403, 'Anda tidak berhak melakukan aksi ini.');
        }
    }
}
