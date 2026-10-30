<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_MINUTES = 15;
    /** Pesan error seragam supaya penyerang tidak tahu email mana yang terdaftar. */
    private const GENERIC_ERROR = 'Email atau password salah, atau akun terkunci sementara.';

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email'    => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $email = Str::lower($data['email']);
        $user  = User::where('email', $email)->first(); // query berparameter (aman dari SQL injection)

        if (! $user) {
            return $this->fail(null, $email, 'Email tidak terdaftar');
        }
        if ($user->locked_until && $user->locked_until->isFuture()) {
            return $this->fail($user, $email, 'Akun terkunci');
        }
        if ($user->status !== 'active') {
            return $this->fail($user, $email, 'Akun nonaktif');
        }
        if ($user->branch_id && ! $user->branch?->is_active) {
            return $this->fail($user, $email, 'Cabang nonaktif');
        }

        if (! Hash::check($data['password'], $user->password_hash)) {
            $attempts = $user->failed_attempts + 1;

            if ($attempts >= self::MAX_ATTEMPTS) {
                $user->forceFill([
                    'failed_attempts' => 0,
                    'locked_until'    => now()->addMinutes(self::LOCK_MINUTES),
                ])->save();

                AuditLog::record('auth.account_locked', 'success', 'users', $user->user_id,
                    'Akun terkunci ' . self::LOCK_MINUTES . ' menit setelah ' . self::MAX_ATTEMPTS . ' percobaan gagal', $user);
            } else {
                $user->forceFill(['failed_attempts' => $attempts])->save();
            }

            return $this->fail($user, $email, 'Password salah');
        }

        // Berhasil
        $user->forceFill([
            'failed_attempts' => 0,
            'locked_until'    => null,
            'last_login_at'   => now(),
        ])->save();

        Auth::login($user);
        $request->session()->regenerate(); // cegah session fixation

        LoginAttempt::create([
            'user_id' => $user->user_id, 'email_attempted' => $email,
            'ip_address' => $request->ip(), 'success' => true,
        ]);
        AuditLog::record('auth.login', 'success', null, null, null, $user);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        AuditLog::record('auth.logout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function fail(?User $user, string $email, string $reason): RedirectResponse
    {
        LoginAttempt::create([
            'user_id' => $user?->user_id, 'email_attempted' => $email,
            'ip_address' => request()->ip(), 'success' => false, 'failure_reason' => $reason,
        ]);
        AuditLog::record('auth.login_failed', 'failed', null, null, $reason, $user);

        return back()->withErrors(['email' => self::GENERIC_ERROR])->onlyInput('email');
    }
}
