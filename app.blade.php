<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FinGuard')</title>
    {{-- IBM Plex Sans: keluarga huruf berangka rata dan terbaca jelas di tabel keuangan. Cadangan: Segoe UI. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ground:#F3F4F6; --panel:#fff; --ink:#111827; --ink-2:#4B5563; --ink-3:#6B7280;
            --shadow:0 1px 2px rgba(17,24,39,.07),0 2px 6px rgba(17,24,39,.05); --shadow-up:0 6px 18px rgba(17,24,39,.10); --deep:#0E2F2A; --deep-2:#163C36; --deep-3:#1D4D45; --deep-line:#24544C;
            --line:#D9DEE5; --line-soft:#E8EBEF;
            --accent:#0E6B5C; --accent-d:#0B5A4D; --accent-l:#E3F1EE;
            --pos:#146C43; --neg:#B42318; --warn:#7A5200;
            --side:216px; --r:6px;
            --font:'IBM Plex Sans','Segoe UI',system-ui,-apple-system,Roboto,sans-serif;
        }
        * { box-sizing:border-box; }
        html { -webkit-text-size-adjust:100%; }
        body { margin:0; font-family:var(--font); font-size:14px; line-height:1.45; color:var(--ink); background:var(--ground); font-variant-numeric:tabular-nums; }
        a { color:var(--accent-d); }

        /* Petunjuk bahwa elemen bisa dipakai */
        a[href], button, summary, select, label[for], [role="button"], input[type="checkbox"], input[type="radio"], input[type="submit"] { cursor:pointer; }
        button:disabled, [aria-disabled="true"], input:disabled, select:disabled { cursor:not-allowed; }
        :focus-visible { outline:2px solid #0E6B5C; outline-offset:2px; }
        .sidebar :focus-visible, .topbar :focus-visible, body.guest .guest-box > :focus-visible { outline-color:#8FD8C6; }
        .sr-only { position:absolute; width:1px; height:1px; margin:-1px; padding:0; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        .skip { position:absolute; left:8px; top:-60px; background:#fff; color:var(--ink); padding:8px 12px; border-radius:4px; z-index:100; }
        .skip:focus { top:8px; }

        /* ---------- Sidebar ---------- */
        .sidebar { position:fixed; inset:0 auto 0 0; width:var(--side); background:var(--deep); color:#CFE0DC; display:flex; flex-direction:column; z-index:30; box-shadow:2px 0 12px rgba(14,47,42,.18); transition:transform .15s; }
        .logo { padding:16px 16px 14px; color:#fff; font-weight:600; font-size:16px; letter-spacing:.2px; border-bottom:1px solid var(--deep-line); }
        .nav { flex:1; overflow-y:auto; padding:8px 8px; }
        .nav-title { font-size:12px; color:#9DBAB4; padding:12px 10px 4px; }
        .nav a { transition:background .15s, color .15s, padding-left .15s; display:block; padding:7px 10px; margin:1px 0; border-radius:4px; color:#CFE0DC; text-decoration:none; font-size:13.5px; }
        .nav a:hover { background:var(--deep-2); color:#fff; padding-left:14px; }
        /* Garis di kiri hanya menandai halaman yang sedang dibuka */
        .nav a[aria-current="page"] { background:var(--deep-3); color:#fff; font-weight:500; box-shadow:inset 2px 0 0 #7DD3BD; }
        .nav-n { float:right; background:#E8F0EE; color:#0E2F2A; border-radius:3px; padding:0 6px; font-size:12px; font-weight:600; }
        .side-foot { padding:12px; border-top:1px solid var(--deep-line); }
        .user .nm { color:#fff; font-size:13.5px; font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .user .rl { font-size:12.5px; color:#9DBAB4; margin-bottom:10px; }
        .logout { width:100%; background:transparent; color:#CFE0DC; border:1px solid #6E9A91; border-radius:4px; padding:6px; font-size:13px; font-family:inherit; }
        .logout:hover { background:var(--deep-2); color:#fff; }

        /* ---------- Topbar mobile ---------- */
        .topbar { display:none; position:sticky; top:0; z-index:20; background:var(--deep); color:#fff; padding:6px 10px; align-items:center; gap:8px; }
        .topbar button { background:transparent; border:0; color:#fff; padding:0 10px; min-height:44px; display:flex; align-items:center; gap:8px; font-family:inherit; font-size:14px; }
        .topbar .t { font-weight:600; font-size:15px; }
        .scrim { display:none; position:fixed; inset:0; background:rgba(17,24,39,.5); z-index:25; }

        /* ---------- Konten ---------- */
        .shell { margin-left:var(--side); }
        main { max-width:1360px; padding:20px 24px 40px; }
        h1 { font-size:20px; margin:0 0 14px; font-weight:600; letter-spacing:-.01em; }
        h2 { font-size:15px; margin:0 0 10px; font-weight:600; }
        h3 { font-size:14px; margin:0 0 6px; font-weight:600; }
        .card { background:var(--panel); border:1px solid var(--line); border-radius:var(--r); padding:14px 16px; margin-bottom:12px; box-shadow:var(--shadow); }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; margin-bottom:12px; }
        .grid .card { margin-bottom:0; }
        .stat .label { color:var(--ink-2); font-size:12.5px; }
        .stat .value { font-size:21px; font-weight:600; margin-top:2px; }

        table { width:100%; border-collapse:collapse; font-size:13.5px; }
        th, td { text-align:left; padding:8px 10px; border-bottom:1px solid var(--line-soft); vertical-align:top; }
        th { color:var(--ink-2); font-weight:500; font-size:12.5px; background:#FAFAFB; border-bottom:1px solid var(--line); white-space:nowrap; }
        tbody tr:hover { background:#FAFAFB; }
        tr:last-child td { border-bottom:0; }
        .num { text-align:right; font-variant-numeric:tabular-nums; white-space:nowrap; }
        .scroll { overflow-x:auto; }

        .badge { display:inline-block; padding:1px 8px; border-radius:3px; font-size:12px; font-weight:500; background:#E5E7EB; color:#374151; white-space:nowrap; }
        .b-posted, .b-success, .b-income, .b-active { background:#E1F2E8; color:var(--pos); }
        .b-pending_approval, .b-failed { background:#FBF1D4; color:var(--warn); }
        .b-voided, .b-denied, .b-expense { background:#FBE4E1; color:var(--neg); }
        .b-inactive { background:#E5E7EB; color:var(--ink-3); }

        label { display:block; font-size:13px; font-weight:500; margin:12px 0 4px; color:#374151; }
        input, select, textarea { width:100%; padding:7px 10px; border:1px solid #6B7280; border-radius:4px; font-size:14px; background:#fff; color:var(--ink); font-family:inherit; }
        input:focus, select:focus, textarea:focus { outline:2px solid var(--accent); outline-offset:1px; border-color:var(--accent); }

        .btn { display:inline-block; margin-top:14px; background:var(--accent); color:#fff; border:0; border-radius:4px; padding:7px 16px; font-size:14px; font-weight:500; font-family:inherit; text-decoration:none; }
        .btn:hover { background:var(--accent-d); }
        .btn:active { background:#084A3F; }
        .btn-sm { margin:0; padding:4px 10px; font-size:13px; }
        .btn:disabled, .btn[disabled] { opacity:.45; }
        .btn:disabled:hover { background:inherit; }
        .btn-danger { background:var(--neg); } .btn-danger:hover { background:#8E1B12; }
        .btn-light { background:#fff; color:var(--accent-d); border:1px solid #6B9F95; } .btn-light:hover { background:var(--accent-l); }

        .err { color:var(--neg); font-size:13px; margin-top:4px; }
        .flash { background:#E1F2E8; color:var(--pos); padding:9px 14px; border-radius:var(--r); margin-bottom:12px; border:1px solid #9BCBB1; }
        .muted { color:var(--ink-2); }
        .row { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
        .row input, .row select { width:auto; }
        form.inline { display:inline; }

        /* ---------- Halaman tamu ---------- */
        body.guest { min-height:100vh; display:grid; place-items:center; padding:24px; background:var(--deep); }
        .guest-box { width:100%; max-width:400px; }
        .guest-brand { text-align:center; font-size:22px; font-weight:600; margin-bottom:4px; color:#fff; }
        .guest-tag { text-align:center; color:#B9D2CD; font-size:13.5px; margin-bottom:16px; }
        body.guest main { max-width:none; padding:0; }
        body.guest .btn { width:100%; text-align:center; }

        /* ---------- Responsif ---------- */
        @media (max-width:860px) {
            .sidebar { transform:translateX(-100%); visibility:hidden; }
            body.nav-open .sidebar { transform:none; visibility:visible; }
            body.nav-open .scrim { display:block; }
            .shell { margin-left:0; }
            .topbar { display:flex; }
            main { padding:14px 12px 32px; }
            .nav a { padding:12px 10px; }
            .logout, .btn, .btn-sm { min-height:44px; }
            .btn-sm { padding:10px 14px; }
            input, select, textarea { min-height:44px; font-size:16px; }
        }
        @media (prefers-reduced-motion:reduce) { * { transition:none !important; animation:none !important; } }
    </style>
</head>
@php
    $u = auth()->user();
    $roleLabel = '';
    $cabangLabel = null;
    if ($u) {
        foreach (['hq_admin' => 'Admin Pusat', 'branch_admin' => 'Admin Cabang', 'staff' => 'Staf', 'auditor' => 'Auditor'] as $r => $l) {
            if ($u->hasRole($r)) { $roleLabel = $l; break; }
        }
        $cabangLabel = $u->branch?->branch_name;
    }
    $cur = fn ($pattern) => request()->routeIs($pattern) ? 'page' : 'false';
    // Jumlah permintaan hapus yang menunggu keputusan DARI admin ini (bukan yang diajukannya sendiri).
    $menungguKeputusan = ($u && $u->hasRole('hq_admin'))
        ? \App\Models\DeletionRequest::where('status', 'pending')->where('requested_by', '<>', $u->user_id)->count()
        : 0;
@endphp
<body class="{{ auth()->check() ? '' : 'guest' }}">
@auth
    <a class="skip" href="#isi">Lewati ke konten</a>
    <div class="scrim" id="scrim"></div>

    <aside class="sidebar" id="sidebar">
        <div class="logo">FinGuard</div>

        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" aria-current="{{ $cur('dashboard') }}">Dashboard</a>

            @if ($u->hasRole('staff', 'branch_admin', 'hq_admin'))
                <div class="nav-title">Keuangan</div>
                <a href="{{ route('transactions.index') }}" aria-current="{{ $cur('transactions.index') }}">Transaksi</a>
            @endif
            @if ($u->hasRole('staff'))
                <a href="{{ route('transactions.create') }}" aria-current="{{ $cur('transactions.create') }}">Input Transaksi</a>
            @endif
            @if ($u->hasRole('branch_admin', 'hq_admin'))
                <a href="{{ route('approvals.index') }}" aria-current="{{ $cur('approvals.*') }}">Persetujuan</a>
                <a href="{{ route('reports.index') }}" aria-current="{{ $cur('reports.*') }}">Laporan</a>
            @endif

            @if ($u->hasRole('branch_admin', 'hq_admin'))
                <div class="nav-title">Pengelolaan</div>
            @endif
            @if ($u->hasRole('branch_admin'))
                <a href="{{ route('staff.index') }}" aria-current="{{ $cur('staff.*') }}">Staf</a>
            @endif
            @if ($u->hasRole('hq_admin'))
                <a href="{{ route('branches.index') }}" aria-current="{{ $cur('branches.*') }}">Cabang</a>
                <a href="{{ route('branch-admins.index') }}" aria-current="{{ $cur('branch-admins.*') }}">Admin Cabang</a>
                <a href="{{ route('deletion-requests.index') }}" aria-current="{{ $cur('deletion-requests.*') }}">Permintaan Hapus @if ($menungguKeputusan > 0) <span class="nav-n" aria-label="{{ $menungguKeputusan }} menunggu keputusan Anda">{{ $menungguKeputusan }}</span>@endif</a>
            @endif

            @if ($u->hasRole('auditor'))
                <div class="nav-title">Pengawasan</div>
                <a href="{{ route('audit.index') }}" aria-current="{{ $cur('audit.*') }}">Audit Log</a>
            @endif
        </nav>

        <div class="side-foot">
            <div class="user">
                <div class="nm">{{ $u->name }}</div>
                <div class="rl">{{ $roleLabel }}@if ($cabangLabel) &middot; {{ $cabangLabel }}@endif</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout">Keluar</button>
            </form>
        </div>
    </aside>

    <header class="topbar">
        <button type="button" id="menu-btn" aria-controls="sidebar" aria-expanded="false">Menu</button>
        <span class="t">FinGuard</span>
    </header>

    <div class="shell">
        <main id="isi">
            @if (session('status'))
                <div class="flash" role="status">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('menu-btn'), scrim = document.getElementById('scrim');
            function set(open) {
                document.body.classList.toggle('nav-open', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            btn.addEventListener('click', function () { set(!document.body.classList.contains('nav-open')); });
            scrim.addEventListener('click', function () { set(false); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && document.body.classList.contains('nav-open')) { set(false); btn.focus(); }
            });
        })();
    </script>
@else
    <div class="guest-box">
        <div class="guest-brand">FinGuard</div>
        <div class="guest-tag">Sistem keuangan multi-cabang dengan akses terkontrol</div>
        <main id="isi">
            @if (session('status'))
                <div class="flash" role="status">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
@endauth
</body>
</html>
