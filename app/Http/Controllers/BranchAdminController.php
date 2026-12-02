<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\User;
use App\Services\AccountService;
use App\Services\DeletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Admin pusat mengelola admin cabang. */
class BranchAdminController extends Controller
{
    public function index(Request $request, DeletionService $deletions): View
    {
        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50], true) ? (int) $request->input('per_page') : 10;
        $admins = User::query()
            ->with('branch')
            ->whereHas('role', fn ($q) => $q->where('role_name', 'branch_admin'))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return view('branch_admins.index', [
            'admins'     => $admins,
            'hasTrx'     => $deletions->adminIdsWithTransactions(),
            'pendingDel' => $deletions->pendingEntityIds(DeletionService::BRANCH_ADMIN),
        ]);
    }

    public function create(): View
    {
        return view('branch_admins.create', ['branches' => Branch::where('is_active', true)->orderBy('branch_name')->get()]);
    }

    public function store(Request $request, AccountService $accounts): RedirectResponse
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,branch_id'],
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'  => ['required', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()],
        ]);

        // Role selalu branch_admin; hanya cabang yang dipilih admin pusat.
        $accounts->create($request->user(), 'branch_admin', (int) $data['branch_id'], $data);

        return redirect()->route('branch-admins.index')->with('status', 'Akun admin cabang dibuat.');
    }

    public function edit(int $id): View
    {
        return view('branch_admins.edit', ['admin' => $this->findAdmin($id)]);
    }

    /** Hanya nama dan email. Role dan cabang sengaja tidak bisa diubah dari sini (mencegah eskalasi hak akses). */
    public function update(Request $request, int $id): RedirectResponse
    {
        $admin = $this->findAdmin($id);

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($id, 'user_id')],
        ]);

        $admin->forceFill(['name' => $data['name'], 'email' => mb_strtolower($data['email'])])->save();

        AuditLog::record('users.update', 'success', 'users', $id);

        return redirect()->route('branch-admins.index')->with('status', 'Data admin cabang diperbarui.');
    }

    public function toggle(Request $request, int $id, AccountService $accounts): RedirectResponse
    {
        $target = User::findOrFail($id);
        $new = $accounts->toggle($request->user(), $target);

        return back()->with('status', $new === 'active' ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }

    private function findAdmin(int $id): User
    {
        return User::whereKey($id)
            ->whereHas('role', fn ($q) => $q->where('role_name', 'branch_admin'))
            ->firstOrFail();
    }
}
