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
            --ground:#F2F6F5; --panel:#fff; --ink:#111827; --ink-2:#4B5563; --ink-3:#6B7280;
            --shadow:0 1px 2px rgba(16,32,29,.05),0 4px 14px rgba(16,32,29,.05); --shadow-up:0 8px 24px rgba(16,32,29,.10); --deep:#0E2F2A; --deep-2:#163C36; --deep-3:#1D4D45; --deep-line:#24544C;
            --line:#D9DEE5; --line-soft:#E8EBEF;
            --accent:#0E6B5C; --accent-d:#0B5A4D; --accent-l:#E3F1EE;
            --pos:#146C43; --neg:#B42318; --warn:#7A5200;
            --side:236px; --r:14px; --r-sm:8px;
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
        .skip { position:absolute; left:8px; top:-60px; background:#fff; color:var(--ink); padding:8px 12px; border-radius:var(--r-sm); z-index:100; }
        .skip:focus { top:8px; }

        /* ---------- Sidebar ---------- */
        .sidebar { position:fixed; inset:0 auto 0 0; width:var(--side); background:var(--deep); color:#CFE0DC; display:flex; flex-direction:column; z-index:30; box-shadow:2px 0 12px rgba(14,47,42,.18); transition:transform .15s; }
        .logo { display:flex; align-items:center; gap:11px; padding:18px 16px 16px; border-bottom:1px solid var(--deep-line); }
        .logo-mark { flex:none; width:38px; height:38px; border-radius:10px; display:grid; place-items:center; background:linear-gradient(135deg,#1C8F7A,#0E6B5C); box-shadow:0 4px 12px rgba(0,0,0,.25); }
        .logo-mark svg { width:21px; height:21px; color:#fff; }
        .logo-name { color:#fff; font-weight:600; font-size:17px; letter-spacing:-.01em; line-height:1.1; }
        .logo-sub { font-size:10.5px; letter-spacing:.08em; text-transform:uppercase; color:#A9C4BE; margin-top:3px; }
        .me { display:flex; align-items:center; gap:10px; margin:14px 10px 2px; padding:10px; border-radius:10px; background:var(--deep-2); border:1px solid var(--deep-line); min-width:0; }
        .av { flex:none; width:34px; height:34px; border-radius:9px; background:#E3F1EE; color:var(--deep); display:grid; place-items:center; font-size:12.5px; font-weight:600; }
        .me .nm { color:#fff; font-size:13.5px; font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .me .rl { font-size:12px; color:#B3CBC6; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .me > div { min-width:0; }
        .nav { flex:1; overflow-y:auto; padding:6px 10px 10px; }
        .nav-title { font-size:12px; color:#A9C4BE; padding:14px 10px 5px; }
        .nav a { display:flex; align-items:center; gap:11px; padding:8px 10px; margin:2px 0; border-radius:8px; color:#CFE0DC; text-decoration:none; font-size:13.5px; transition:background .15s, color .15s; }
        .nav a svg { flex:none; width:18px; height:18px; }
        .nav a:hover { background:var(--deep-2); color:#fff; }
        .nav a[aria-current="page"] { background:#1F5A50; color:#fff; font-weight:500; }
        .nav-n { margin-left:auto; background:#E8F0EE; color:#0E2F2A; border-radius:6px; padding:0 7px; font-size:12px; font-weight:600; }
        .side-foot { padding:12px 14px 14px; border-top:1px solid var(--deep-line); }
        .logout { width:100%; display:flex; align-items:center; justify-content:center; gap:8px; background:transparent; color:#CFE0DC; border:1px solid #6E9A91; border-radius:8px; padding:8px; font-size:13px; font-family:inherit; }
        .logout svg { width:16px; height:16px; }
        .logout:hover { background:var(--deep-2); color:#fff; }

        /* ---------- Topbar mobile ---------- */
        .topbar { display:none; position:sticky; top:0; z-index:20; background:var(--deep); color:#fff; padding:6px 10px; align-items:center; gap:8px; }
        .topbar button { background:transparent; border:0; color:#fff; padding:0 10px; min-height:44px; display:flex; align-items:center; gap:8px; font-family:inherit; font-size:14px; }
        .topbar .t { font-weight:600; font-size:15px; }
        .scrim { display:none; position:fixed; inset:0; background:rgba(17,24,39,.5); z-index:25; }

        /* ---------- Konten ---------- */
        .shell { margin-left:var(--side); }
        main { max-width:1360px; padding:26px 28px 44px; }
        h1 { font-size:22px; margin:0 0 14px; font-weight:600; letter-spacing:-.01em; }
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

        .badge { display:inline-block; padding:2px 9px; border-radius:6px; font-size:12px; font-weight:500; background:#E5E7EB; color:#374151; white-space:nowrap; }
        .b-posted, .b-success, .b-income, .b-active { background:#E1F2E8; color:var(--pos); }
        .b-pending_approval, .b-failed { background:#FBF1D4; color:var(--warn); }
        .b-voided, .b-denied, .b-expense { background:#FBE4E1; color:var(--neg); }
        .b-inactive { background:#E5E7EB; color:var(--ink-3); }

        label { display:block; font-size:13px; font-weight:500; margin:12px 0 4px; color:#374151; }
        input, select, textarea { width:100%; padding:7px 10px; border:1px solid #6B7280; border-radius:var(--r-sm); font-size:14px; background:#fff; color:var(--ink); font-family:inherit; }
        input:focus, select:focus, textarea:focus { outline:2px solid var(--accent); outline-offset:1px; border-color:var(--accent); }

        .btn { display:inline-block; margin-top:14px; background:var(--accent); color:#fff; border:0; border-radius:var(--r-sm); padding:7px 16px; font-size:14px; font-weight:500; font-family:inherit; text-decoration:none; }
        .btn:hover { background:var(--accent-d); }
        .btn:active { background:#084A3F; }
        .btn-sm { margin:0; padding:4px 10px; font-size:13px; }
        .btn:disabled, .btn[disabled] { opacity:.45; }
        .btn:disabled:hover { background:inherit; }
        .btn-danger { background:var(--neg); } .btn-danger:hover { background:#8E1B12; }
        .btn-light { background:#fff; color:var(--accent-d); border:1px solid #6B9F95; } .btn-light:hover { background:var(--accent-l); }

        .temp { background:#FFF8E1; border:1px solid #E6C766; border-radius:var(--r); padding:14px 16px; margin-bottom:16px; color:#4A3500; }
        .temp b { display:block; margin-bottom:8px; }
        .temp-row { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
        .temp code { font-family:ui-monospace,Consolas,monospace; font-size:18px; font-weight:600; letter-spacing:.04em; background:#fff; border:1px solid #E6C766; border-radius:var(--r-sm); padding:6px 12px; user-select:all; }
        .temp small { display:block; margin-top:8px; color:#5C4600; font-size:12.5px; }
        .temp .btn-sm { margin:0; }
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
    $initials = '';
    if ($u) { foreach (array_slice(preg_split('/\s+/', trim((string) $u->name)), 0, 2) as $w) { $initials .= mb_strtoupper(mb_substr($w, 0, 1)); } }
    $ico = [
        'grid'   => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'list'   => '<path d="M8 6h13M8 12h13M8 18h13"/><path d="M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>',
        'plus'   => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
        'check'  => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/>',
        'doc'    => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        'users'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18.5 14.2a6.5 6.5 0 0 1 3 5.8"/>',
        'build'  => '<path d="M4 21V5a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v16"/><path d="M14 10h5a1 1 0 0 1 1 1v10"/><path d="M8 8h2M8 12h2M8 16h2M3 21h18"/>',
        'shield' => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/>',
        'trash'  => '<path d="M4 7h16M10 11v6M14 11v6"/><path d="M6 7l1 13a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1l1-13M9 7V4h6v3"/>',
        'search' => '<circle cx="11" cy="11" r="6"/><path d="m20 20-4.2-4.2"/>',
        'out'    => '<path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3M16 8l4 4-4 4M20 12H9"/>',
    ];
    $svg = fn ($k) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ico[$k] . '</svg>';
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
        <div class="logo">
            <div class="logo-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg></div>
            <div><div class="logo-name">FinGuard</div><div class="logo-sub">Multi-cabang</div></div>
        </div>

        <div class="me">
            <div class="av" aria-hidden="true">{{ $initials }}</div>
            <div><div class="nm">{{ $u->name }}</div><div class="rl">{{ $roleLabel }} @if ($cabangLabel) &middot; {{ $cabangLabel }}@endif</div></div>
        </div>

        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" aria-current="{{ $cur('dashboard') }}">{!! $svg('grid') !!}Dashboard</a>

            @if ($u->hasRole('staff', 'branch_admin', 'hq_admin'))
                <div class="nav-title">Keuangan</div>
                <a href="{{ route('transactions.index') }}" aria-current="{{ $cur('transactions.index') }}">{!! $svg('list') !!}Transaksi</a>
            @endif
            @if ($u->hasRole('staff'))
                <a href="{{ route('transactions.create') }}" aria-current="{{ $cur('transactions.create') }}">{!! $svg('plus') !!}Input Transaksi</a>
            @endif
            @if ($u->hasRole('branch_admin', 'hq_admin'))
                <a href="{{ route('approvals.index') }}" aria-current="{{ $cur('approvals.*') }}">{!! $svg('check') !!}Persetujuan</a>
                <a href="{{ route('reports.index') }}" aria-current="{{ $cur('reports.*') }}">{!! $svg('doc') !!}Laporan</a>
            @endif

            @if ($u->hasRole('branch_admin', 'hq_admin'))
                <div class="nav-title">Pengelolaan</div>
            @endif
            @if ($u->hasRole('branch_admin'))
                <a href="{{ route('staff.index') }}" aria-current="{{ $cur('staff.*') }}">{!! $svg('users') !!}Staf</a>
            @endif
            @if ($u->hasRole('hq_admin'))
                <a href="{{ route('branches.index') }}" aria-current="{{ $cur('branches.*') }}">{!! $svg('build') !!}Cabang</a>
                <a href="{{ route('branch-admins.index') }}" aria-current="{{ $cur('branch-admins.*') }}">{!! $svg('shield') !!}Admin Cabang</a>
                <a href="{{ route('deletion-requests.index') }}" aria-current="{{ $cur('deletion-requests.*') }}">{!! $svg('trash') !!}Permintaan Hapus @if ($menungguKeputusan > 0) <span class="nav-n" aria-label="{{ $menungguKeputusan }} menunggu keputusan Anda">{{ $menungguKeputusan }}</span>@endif</a>
            @endif

            @if ($u->hasRole('auditor'))
                <div class="nav-title">Pengawasan</div>
                <a href="{{ route('audit.index') }}" aria-current="{{ $cur('audit.*') }}">{!! $svg('search') !!}Audit Log</a>
            @endif
        </nav>

        <div class="side-foot">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout">{!! $svg('out') !!}Keluar dari akun</button>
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
            @if (session('temp_password'))
                <div class="temp" role="alert">
                    <b>Sandi sementara untuk {{ session('temp_password_for') }}</b>
                    <div class="temp-row">
                        <code id="tp">{{ session('temp_password') }}</code>
                        <button type="button" class="btn btn-sm btn-light" id="tp-copy">Salin</button>
                    </div>
                    <small>Tampil sekali ini saja. Sampaikan langsung ke yang bersangkutan. Sandi lama sudah tidak berlaku, dan ia wajib menggantinya saat login.</small>
                </div>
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
    <script>
        (function () {
            var b = document.getElementById('tp-copy'), c = document.getElementById('tp');
            if (!b || !c) return;
            b.addEventListener('click', function () {
                function done() { b.textContent = 'Tersalin'; }
                if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(c.textContent).then(done, function () {}); return; }
                var r = document.createRange(); r.selectNodeContents(c);
                var sel = window.getSelection(); sel.removeAllRanges(); sel.addRange(r);
                try { if (document.execCommand('copy')) done(); } catch (e) {}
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
