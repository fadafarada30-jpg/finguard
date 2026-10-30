<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoginAttempt;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function index(): View
    {
        return view('audit.index', [
            'logs'     => AuditLog::query()->orderByDesc('audit_log_id')->limit(100)->get(),
            'attempts' => LoginAttempt::query()->orderByDesc('login_attempt_id')->limit(100)->get(),
        ]);
    }
}
