<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Admin pusat mengelola admin cabang. */
class BranchAdminController extends Controller
{
    public function index(): View
    {
        $admins = User::query()
            ->with('branch')
            ->whereHas('role', fn ($q) => $q->where('role_name', 'branch_admin'))
            ->orderBy('name')
            ->get();

        return view('branch_admins.index', compact('admins'));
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

    public function toggle(Request $request, int $id, AccountService $accounts): RedirectResponse
    {
        $target = User::findOrFail($id);
        $new = $accounts->toggle($request->user(), $target);

        return back()->with('status', $new === 'active' ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }
}
