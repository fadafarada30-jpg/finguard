<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRule;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\User;
use App\Services\DeletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin pusat mengelola cabang dan batas nominal approval. */
class BranchController extends Controller
{
    public function index(Request $request, DeletionService $deletions): View
    {
        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50], true) ? (int) $request->input('per_page') : 10;
        $branches = Branch::query()->withCount('users')->with('approvalRule')->orderBy('branch_name')->paginate($perPage)->withQueryString();

        return view('branches.index', [
            'branches'    => $branches,
            'hasTrx'      => $deletions->branchIdsWithTransactions(),
            'pendingDel'  => $deletions->pendingEntityIds(DeletionService::BRANCH),
        ]);
    }

    public function create(): View
    {
        return view('branches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'branch_code' => ['required', 'regex:/^[A-Z0-9]{2,20}$/', 'unique:branches,branch_code'],
            'branch_name' => ['required', 'string', 'max:100'],
            'address'     => ['nullable', 'string', 'max:255'],
            'threshold'   => ['required', 'numeric', 'min:1', 'max:9999999999999'],
        ]);

        $branch = DB::transaction(function () use ($data) {
            $branch = new Branch();
            $branch->forceFill([
                'branch_code' => $data['branch_code'],
                'branch_name' => $data['branch_name'],
                'address'     => $data['address'] ?? null,
                'is_active'   => true,
            ])->save();

            ApprovalRule::create(['branch_id' => $branch->branch_id, 'amount_threshold' => $data['threshold']]);

            return $branch;
        });

        AuditLog::record('branches.create', 'success', 'branches', $branch->branch_id);

        return redirect()->route('branches.index')->with('status', 'Cabang dibuat.');
    }

    public function edit(int $id): View
    {
        $branch = Branch::findOrFail($id);

        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $branch = Branch::findOrFail($id);

        $data = $request->validate([
            'branch_code' => ['required', 'regex:/^[A-Z0-9]{2,20}$/', Rule::unique('branches', 'branch_code')->ignore($id, 'branch_id')],
            'branch_name' => ['required', 'string', 'max:100'],
            'address'     => ['nullable', 'string', 'max:255'],
        ]);

        $branch->forceFill([
            'branch_code' => $data['branch_code'],
            'branch_name' => $data['branch_name'],
            'address'     => $data['address'] ?? null,
        ])->save();

        AuditLog::record('branches.update', 'success', 'branches', $id);

        return redirect()->route('branches.index')->with('status', 'Data cabang diperbarui.');
    }


    public function toggle(int $id): RedirectResponse
    {
        $branch = Branch::findOrFail($id);
        $branch->is_active = ! $branch->is_active;
        $branch->save();

        if (! $branch->is_active) {
            // Cabang nonaktif: putuskan sesi semua pengguna cabang tersebut.
            $userIds = User::where('branch_id', $id)->pluck('user_id');
            DB::table('sessions')->whereIn('user_id', $userIds)->delete();
        }

        AuditLog::record($branch->is_active ? 'branches.activate' : 'branches.deactivate', 'success', 'branches', $id);

        return back()->with('status', $branch->is_active ? 'Cabang diaktifkan.' : 'Cabang dinonaktifkan.');
    }

    public function updateThreshold(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'threshold' => ['required', 'numeric', 'min:1', 'max:9999999999999'],
        ]);

        Branch::findOrFail($id);

        $rule = ApprovalRule::where('branch_id', $id)->first();
        if ($rule) {
            $rule->amount_threshold = $data['threshold'];
            $rule->save();
        } else {
            ApprovalRule::create(['branch_id' => $id, 'amount_threshold' => $data['threshold']]);
        }

        AuditLog::record('branches.update_threshold', 'success', 'branches', $id);

        return back()->with('status', 'Batas approval diperbarui.');
    }
}
