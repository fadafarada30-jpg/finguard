<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordChangeController extends Controller
{
    /** Sandi lama yang tidak boleh dipakai lagi (jumlah terakhir yang diingat). */
    private const HISTORY = 5;

    public function edit(Request $request): View
    {
        return view('auth.change-password', ['forced' => (bool) $request->user()->must_change_password]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'confirmed', PasswordRule::min(10)->letters()->mixedCase()->numbers()->symbols()],
        ]);

        if (! Hash::check($data['current_password'], $user->password_hash)) {
            AuditLog::record('auth.password_change', 'failed', 'users', $user->user_id, 'Sandi saat ini salah');
            return back()->withErrors(['current_password' => 'Sandi saat ini salah.']);
        }

        $dipakai = Hash::check($data['password'], $user->password_hash)
            || DB::table('password_history')->where('user_id', $user->user_id)->orderByDesc('password_history_id')->limit(self::HISTORY)->pluck('password_hash')
                ->contains(fn ($h) => Hash::check($data['password'], $h));

        if ($dipakai) {
            return back()->withErrors(['password' => 'Sandi baru tidak boleh sama dengan ' . self::HISTORY . ' sandi terakhir Anda.']);
        }

        DB::transaction(function () use ($user, $data) {
            $hash = Hash::make($data['password']);
            $user->forceFill(['password_hash' => $hash, 'must_change_password' => false])->save();
            DB::table('password_history')->insert(['user_id' => $user->user_id, 'password_hash' => $hash]);
        });

        // Perangkat lain yang masih login dengan sandi lama ikut diputus.
        $request->session()->regenerate();
        DB::table('sessions')->where('user_id', $user->user_id)->where('id', '<>', $request->session()->getId())->delete();

        AuditLog::record('auth.password_change', 'success', 'users', $user->user_id, 'Sandi diganti oleh pemilik akun');

        return redirect()->route('dashboard')->with('status', 'Kata sandi sudah diganti.');
    }
}
