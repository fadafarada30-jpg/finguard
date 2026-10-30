<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Middleware\EnsureActiveAccount;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

// ---- Belum login ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
});

// ---- Sudah login ----
Route::middleware(['auth', EnsureActiveAccount::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Input transaksi: HANYA staf
    Route::middleware(EnsureRole::class . ':staff')->group(function () {
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    });

    // Lihat transaksi: staf (miliknya), admin cabang (cabangnya), admin pusat (semua, read-only). Auditor TIDAK.
    Route::middleware(EnsureRole::class . ':staff,branch_admin,hq_admin')->group(function () {
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{id}', [TransactionController::class, 'show'])->whereNumber('id')->name('transactions.show');
    });

    // Audit log & percobaan login: HANYA auditor
    Route::middleware(EnsureRole::class . ':auditor')->group(function () {
        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
    });
});
