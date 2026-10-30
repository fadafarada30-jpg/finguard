<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FinGuard')</title>
    <style>
        :root { --green:#1B4332; --bg:#F6F4EE; --card:#fff; --line:#E2DED3; --muted:#6b6b6b; --ok:#1E6B3A; --warn:#8A5A00; --bad:#9B2C2C; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:system-ui,-apple-system,"Segoe UI",sans-serif; background:var(--bg); color:#222; }
        header { background:var(--green); color:#fff; padding:12px 20px; display:flex; flex-wrap:wrap; gap:16px; align-items:center; }
        header a { color:#fff; text-decoration:none; opacity:.9; } header a:hover { opacity:1; text-decoration:underline; }
        header .brand { font-weight:700; font-size:18px; margin-right:8px; }
        header .who { margin-left:auto; font-size:14px; display:flex; gap:12px; align-items:center; }
        header button { background:transparent; color:#fff; border:1px solid rgba(255,255,255,.5); border-radius:6px; padding:5px 12px; cursor:pointer; }
        main { max-width:1000px; margin:24px auto; padding:0 16px; }
        h1 { font-size:22px; margin:0 0 16px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:10px; padding:16px; margin-bottom:16px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; }
        .stat .label { color:var(--muted); font-size:13px; } .stat .value { font-size:24px; font-weight:700; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th, td { text-align:left; padding:8px 10px; border-bottom:1px solid var(--line); vertical-align:top; }
        th { color:var(--muted); font-weight:600; }
        .num { text-align:right; font-variant-numeric:tabular-nums; }
        .badge { display:inline-block; padding:2px 8px; border-radius:99px; font-size:12px; background:#eee; }
        .b-posted, .b-success, .b-income { background:#DDF3E4; color:var(--ok); }
        .b-pending_approval, .b-failed { background:#FFF4D6; color:var(--warn); }
        .b-voided, .b-denied, .b-expense { background:#FBE3E3; color:var(--bad); }
        label { display:block; font-size:14px; margin:12px 0 4px; }
        input, select { width:100%; padding:9px 10px; border:1px solid #cfcabd; border-radius:6px; font-size:15px; background:#fff; }
        .btn { display:inline-block; margin-top:16px; background:var(--green); color:#fff; border:0; border-radius:6px; padding:10px 18px; font-size:15px; cursor:pointer; text-decoration:none; }
        .err { color:var(--bad); font-size:13px; margin-top:4px; }
        .flash { background:#DDF3E4; color:var(--ok); padding:10px 14px; border-radius:8px; margin-bottom:16px; }
        .muted { color:var(--muted); }
        .scroll { overflow-x:auto; }
        .btn-sm { margin:0; padding:5px 12px; font-size:13px; }
        .btn-danger { background:var(--bad); }
        .btn-light { background:#fff; color:var(--green); border:1px solid var(--green); }
        .row { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
        .row input { width:auto; }
        form.inline { display:inline; }
        .b-active { background:#DDF3E4; color:var(--ok); } .b-inactive { background:#eee; color:var(--muted); }
    </style>
</head>
<body>
@auth
    <header>
        <span class="brand">FinGuard</span>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        @if (auth()->user()->hasRole('staff', 'branch_admin', 'hq_admin'))
            <a href="{{ route('transactions.index') }}">Transaksi</a>
        @endif
        @if (auth()->user()->hasRole('staff'))
            <a href="{{ route('transactions.create') }}">Input Transaksi</a>
        @endif
        @if (auth()->user()->hasRole('branch_admin', 'hq_admin'))
            <a href="{{ route('approvals.index') }}">Persetujuan</a>
            <a href="{{ route('reports.index') }}">Laporan</a>
        @endif
        @if (auth()->user()->hasRole('branch_admin'))
            <a href="{{ route('staff.index') }}">Staf</a>
        @endif
        @if (auth()->user()->hasRole('hq_admin'))
            <a href="{{ route('branches.index') }}">Cabang</a>
            <a href="{{ route('branch-admins.index') }}">Admin Cabang</a>
        @endif
        @if (auth()->user()->hasRole('auditor'))
            <a href="{{ route('audit.index') }}">Audit Log</a>
        @endif
        <span class="who">
            {{ auth()->user()->name }}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </span>
    </header>
@endauth
<main>
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
