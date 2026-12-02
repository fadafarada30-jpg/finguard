<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Admin cabang mengelola staf di cabangnya. */
class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = in_array((int) $request->input('per_page'), [10, 25, 50], true) ? (int) $request->input('per_page') : 10;
        $staff = User::query()
            ->where('branch_id', $request->user()->branch_id)
            ->whereHas('role', fn ($q) => $q->where('role_name', 'staff'))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return view('staff.index', compact('staff'));
    }

    public function create(): View
    {
        return view('staff.create');
    }

    public function store(Request $request, AccountService $accounts): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()],
        ]);

        // Role = staff dan cabang = cabang admin yang membuat; keduanya bukan dari form.
        $accounts->create($request->user(), 'staff', (int) $request->user()->branch_id, $data);

        return redirect()->route('staff.index')->with('status', 'Akun staf dibuat.');
    }

    public function toggle(Request $request, int $id, AccountService $accounts): RedirectResponse
    {
        $target = User::findOrFail($id);
        $new = $accounts->toggle($request->user(), $target);

        return back()->with('status', $new === 'active' ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }
}
