<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchAdminController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffController;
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

    // Persetujuan & laporan: admin cabang dan admin pusat
    Route::middleware(EnsureRole::class . ':branch_admin,hq_admin')->group(function () {
        Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::post('/transactions/{id}/approve', [ApprovalController::class, 'approve'])->whereNumber('id')->name('transactions.approve');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // Void: HANYA admin cabang
    Route::middleware(EnsureRole::class . ':branch_admin')->group(function () {
        Route::post('/transactions/{id}/void', [ApprovalController::class, 'void'])->whereNumber('id')->name('transactions.void');

        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::post('/staff/{id}/toggle', [StaffController::class, 'toggle'])->whereNumber('id')->name('staff.toggle');
    });

    // Kelola cabang & admin cabang: HANYA admin pusat
    Route::middleware(EnsureRole::class . ':hq_admin')->group(function () {
        Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
        Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
        Route::post('/branches/{id}/toggle', [BranchController::class, 'toggle'])->whereNumber('id')->name('branches.toggle');
        Route::post('/branches/{id}/threshold', [BranchController::class, 'updateThreshold'])->whereNumber('id')->name('branches.threshold');

        Route::get('/branch-admins', [BranchAdminController::class, 'index'])->name('branch-admins.index');
        Route::get('/branch-admins/create', [BranchAdminController::class, 'create'])->name('branch-admins.create');
        Route::post('/branch-admins', [BranchAdminController::class, 'store'])->name('branch-admins.store');
        Route::post('/branch-admins/{id}/toggle', [BranchAdminController::class, 'toggle'])->whereNumber('id')->name('branch-admins.toggle');
    });

    // Audit log & percobaan login: HANYA auditor
    Route::middleware(EnsureRole::class . ':auditor')->group(function () {
        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
    });
});
