<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountPasswordController extends Controller
{
    /** Admin mereset sandi akun di bawahnya. Aturan siapa boleh siapa ada di AccountService::resetPassword. */
    public function reset(Request $request, AccountService $accounts, int $id): RedirectResponse
    {
        $target = User::with('role')->findOrFail($id);

        $temp = $accounts->resetPassword($request->user(), $target);

        // Flash: tampil sekali di halaman berikutnya lalu hilang.
        return back()->with('temp_password', $temp)->with('temp_password_for', $target->name);
    }
}
