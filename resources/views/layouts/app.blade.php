<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FinGuard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ground:#F4F6F4; --panel:#FFFFFF; --surface:#F8FAF9;
            --ink:#10201D; --ink-2:#445652; --ink-3:#5A6D68;
            --deep:#0E2F2A; --deep-2:#153E38; --deep-3:#1B4D45; --deep-line:#24544C; --mint:#8FD8C6;
            --line:#DCE3E1; --line-soft:#E9EEEC;
            --accent:#0E6B5C; --accent-d:#0B5A4D; --accent-a:#084A3F; --accent-l:#E3F1EE;
            --pos:#146C43; --neg:#B42318; --warn:#8A5A00;
            --side:248px; --side-mini:72px;
            --r-lg:20px; --r:16px; --r-sm:10px; --r-pill:999px;
            --sp-1:4px; --sp-2:8px; --sp-3:12px; --sp-4:16px; --sp-5:24px; --sp-6:32px; --sp-7:44px;
            --font:'IBM Plex Sans','Segoe UI',system-ui,-apple-system,Roboto,sans-serif;
        }
        * { box-sizing:border-box; }
        html { -webkit-text-size-adjust:100%; }
        body { margin:0; font-family:var(--font); font-size:14px; line-height:1.55; color:var(--ink); background:var(--ground); font-variant-numeric:tabular-nums; }
        a { color:var(--accent-d); }

        a[href], button, summary, select, label[for], [role="button"], input[type="checkbox"], input[type="radio"], input[type="submit"] { cursor:pointer; }
        button:disabled, [aria-disabled="true"], input:disabled, select:disabled { cursor:not-allowed; }
        :focus-visible { outline:2px solid var(--accent); outline-offset:2px; }
        .sidebar :focus-visible, .topbar :focus-visible, body.guest .guest-box > :focus-visible { outline-color:var(--mint); }
        .sr-only { position:absolute; width:1px; height:1px; margin:-1px; padding:0; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        .skip { position:absolute; left:12px; top:-60px; background:#fff; color:var(--ink); padding:10px 16px; border-radius:var(--r-pill); z-index:100; border:1px solid var(--line); }
        .skip:focus { top:12px; }

        .sidebar { position:fixed; inset:0 auto 0 0; width:var(--side); background:var(--deep); color:#CFE0DC; display:flex; flex-direction:column; z-index:30; border-right:1px solid #09211D; overflow:hidden; transition:width .16s ease, transform .16s ease; }
        .logo-row { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:20px 18px 18px; border-bottom:1px solid var(--deep-line); }
        .logo { display:flex; align-items:center; gap:12px; min-width:0; text-decoration:none; }
        .logo-mark { flex:none; width:36px; height:36px; border-radius:11px; display:grid; place-items:center; background:#15584C; border:1px solid #2A7467; }
        .logo-mark svg { width:19px; height:19px; color:#fff; }
        .logo-text { min-width:0; }
        .logo-name { color:#fff; font-weight:600; font-size:16.5px; letter-spacing:-.015em; line-height:1.15; }
        .logo-sub { font-size:11.5px; color:#A9C4BE; margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .rail-btn { flex:none; width:34px; height:34px; display:grid; place-items:center; background:transparent; border:1px solid transparent; border-radius:var(--r-sm); color:#A9C4BE; transition:background .12s, color .12s, border-color .12s; }
        .rail-btn:hover { background:var(--deep-2); color:#fff; border-color:var(--deep-line); }
        .rail-btn:active { background:var(--deep-3); }
        .rail-btn svg { width:16px; height:16px; transition:transform .16s ease; }

        .me { display:flex; align-items:center; gap:11px; margin:16px 14px 6px; padding:11px 12px; border-radius:12px; background:var(--deep-2); border:1px solid var(--deep-line); min-width:0; }
        .av { flex:none; width:34px; height:34px; border-radius:var(--r-pill); background:#E3F1EE; color:var(--deep); display:grid; place-items:center; font-size:12px; font-weight:600; }
        .me .nm { color:#fff; font-size:13.5px; font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .me .rl { font-size:12px; color:#B3CBC6; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; margin-top:1px; }
        .me-info { min-width:0; }

        .nav { flex:1; overflow-y:auto; padding:8px 14px 14px; }
        .nav-title { font-size:11.5px; font-weight:500; color:#8FB1AA; padding:18px 10px 6px; }
        .nav a { position:relative; display:flex; align-items:center; gap:11px; min-height:42px; padding:9px 12px; margin:3px 0; border-radius:var(--r-sm); color:#CFE0DC; text-decoration:none; font-size:13.5px; transition:background .12s, color .12s; }
        .nav a svg { flex:none; width:18px; height:18px; }
        .nav a:hover { background:var(--deep-2); color:#fff; }
        .nav a:active { background:var(--deep-3); }
        .nav a[aria-current="page"] { background:#184D44; color:#fff; font-weight:600; }
        .nav a[aria-current="page"]::before { content:''; position:absolute; left:0; top:9px; bottom:9px; width:3px; border-radius:0 4px 4px 0; background:var(--mint); }
        .nav-label { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .nav-n { margin-left:auto; background:#E8F0EE; color:#0E2F2A; border-radius:var(--r-pill); padding:1px 8px; font-size:11.5px; font-weight:600; line-height:1.5; }

        .side-foot { padding:14px; border-top:1px solid var(--deep-line); display:grid; gap:8px; }
        .side-link { display:flex; align-items:center; gap:10px; min-height:38px; padding:7px 12px; border-radius:var(--r-sm); color:#B9D2CD; text-decoration:none; font-size:13px; transition:background .12s, color .12s; }
        .side-link svg { flex:none; width:16px; height:16px; }
        .side-link:hover { background:var(--deep-2); color:#fff; }
        .logout { width:100%; display:flex; align-items:center; justify-content:center; gap:8px; min-height:40px; background:transparent; color:#CFE0DC; border:1px solid #4C7B72; border-radius:var(--r-sm); padding:8px 12px; font-size:13px; font-family:inherit; transition:background .12s, color .12s, border-color .12s; }
        .logout svg { flex:none; width:16px; height:16px; }
        .logout:hover { background:var(--deep-2); color:#fff; border-color:#74A39A; }
        .logout:active { background:var(--deep-3); }

        @media (min-width:861px) {
            body.rail-collapsed .sidebar { width:var(--side-mini); }
            body.rail-collapsed .shell { margin-left:var(--side-mini); }
            body.rail-collapsed .logo-row { flex-direction:column; padding:16px 10px 14px; gap:10px; }
            body.rail-collapsed .logo-text,
            body.rail-collapsed .me-info,
            body.rail-collapsed .nav-title,
            body.rail-collapsed .nav-label,
            body.rail-collapsed .side-foot-label { display:none; }
            body.rail-collapsed .me { justify-content:center; padding:8px; margin:12px 10px 6px; }
            body.rail-collapsed .nav { padding:8px 10px; }
            body.rail-collapsed .nav a { justify-content:center; padding:10px; }
            body.rail-collapsed .nav a .nav-n { position:absolute; top:3px; right:3px; margin:0; padding:0 5px; font-size:10px; line-height:1.4; }
            body.rail-collapsed .side-foot { padding:12px 10px; }
            body.rail-collapsed .side-link,
            body.rail-collapsed .logout { justify-content:center; padding:9px; }
            body.rail-collapsed .rail-btn svg { transform:rotate(180deg); }
        }

        .topbar { display:none; position:sticky; top:0; z-index:20; background:var(--deep); color:#fff; padding:8px 14px; align-items:center; gap:12px; border-bottom:1px solid #09211D; }
        .topbar button { background:transparent; border:1px solid #35675E; border-radius:var(--r-pill); color:#fff; padding:0 16px; min-height:44px; display:inline-flex; align-items:center; gap:8px; font-family:inherit; font-size:14px; font-weight:500; }
        .topbar button:hover { background:var(--deep-2); }
        .topbar .t { font-weight:600; font-size:15.5px; }
        .scrim { display:none; position:fixed; inset:0; background:rgba(16,32,29,.48); z-index:25; }

        .shell { margin-left:var(--side); min-height:100vh; display:flex; flex-direction:column; transition:margin-left .16s ease; }
        main { flex:1; width:100%; max-width:1360px; padding:36px 44px 56px; }
        .app-foot { max-width:1360px; width:100%; padding:18px 44px 28px; color:var(--ink-3); font-size:12.5px; border-top:1px solid var(--line-soft); display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; }

        h1 { font-size:26px; margin:0 0 10px; font-weight:600; letter-spacing:-.02em; line-height:1.2; }
        h2 { font-size:16px; margin:0 0 12px; font-weight:600; letter-spacing:-.01em; }
        h3 { font-size:14.5px; margin:0 0 8px; font-weight:600; }

        .page-head { display:flex; justify-content:space-between; align-items:flex-end; gap:16px 24px; flex-wrap:wrap; margin-bottom:28px; padding-bottom:20px; border-bottom:1px solid var(--line); }
        .page-head h1 { margin:0; }
        .page-meta { color:var(--ink-2); font-size:13.5px; margin:6px 0 0; }
        .page-actions { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }

        .card { background:var(--panel); border:1px solid var(--line); border-radius:var(--r); padding:24px 28px; margin-bottom:24px; }
        .card-flush { padding:0; overflow:hidden; }
        .card-head { padding:18px 24px; border-bottom:1px solid var(--line-soft); display:flex; justify-content:space-between; align-items:baseline; gap:12px; flex-wrap:wrap; }
        .card-head h2 { margin:0; font-size:15.5px; }
        .card-head span { font-size:12.5px; color:var(--ink-2); }
        .form-card { max-width:600px; padding:28px 32px; }

        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; margin-bottom:24px; }
        .grid .card { margin-bottom:0; padding:20px 24px; }
        .stat .label { color:var(--ink-2); font-size:13px; }
        .stat .value { font-size:24px; font-weight:600; letter-spacing:-.015em; margin-top:6px; }

        table { width:100%; border-collapse:collapse; font-size:13.5px; }
        th, td { text-align:left; padding:14px 20px; border-bottom:1px solid var(--line-soft); vertical-align:middle; }
        th { color:var(--ink-2); font-weight:500; font-size:12.5px; background:var(--surface); border-bottom:1px solid var(--line); white-space:nowrap; }
        tbody tr:hover { background:#F7FAF9; }
        tr:last-child td { border-bottom:0; }
        .num { text-align:right; font-variant-numeric:tabular-nums; white-space:nowrap; }
        .scroll { overflow-x:auto; }
        .pos { color:var(--pos); }
        .neg { color:var(--neg); }

        .badge { display:inline-flex; align-items:center; padding:3px 11px; border-radius:var(--r-pill); font-size:12px; font-weight:500; background:#E7ECEB; color:#334541; white-space:nowrap; }
        .b-posted, .b-success, .b-income, .b-active { background:#E1F2E8; color:var(--pos); }
        .b-pending_approval, .b-failed { background:#FBF1D4; color:var(--warn); }
        .b-voided, .b-denied, .b-expense { background:#FBE4E1; color:var(--neg); }
        .b-inactive { background:#E7ECEB; color:var(--ink-3); }

        label { display:block; font-size:13.5px; font-weight:500; margin:20px 0 7px; color:var(--ink); }
        label:first-child { margin-top:0; }
        input, select, textarea { width:100%; min-height:44px; padding:10px 14px; border:1px solid #8DA09B; border-radius:var(--r-sm); font-size:14px; background:#fff; color:var(--ink); font-family:inherit; transition:border-color .12s; }
        input:hover, select:hover, textarea:hover { border-color:#4B635E; }
        input:focus, select:focus, textarea:focus { outline:2px solid var(--accent); outline-offset:1px; border-color:var(--accent); }
        .field-hint { font-size:12.5px; color:var(--ink-2); margin:6px 0 0; }
        .req { color:var(--neg); }

        .btn { display:inline-flex; align-items:center; justify-content:center; gap:7px; margin-top:20px; min-height:42px; background:var(--accent); color:#fff; border:1px solid var(--accent); border-radius:var(--r-pill); padding:9px 22px; font-size:13.5px; font-weight:500; font-family:inherit; text-decoration:none; transition:background .12s, border-color .12s; }
        .btn:hover { background:var(--accent-d); border-color:var(--accent-d); }
        .btn:active { background:var(--accent-a); }
        .btn-sm { margin:0; min-height:34px; padding:6px 14px; font-size:13px; border-radius:var(--r-sm); }
        .btn:disabled, .btn[disabled] { opacity:.48; }
        .btn:disabled:hover { background:var(--accent); border-color:var(--accent); }
        .btn-danger { background:var(--neg); border-color:var(--neg); }
        .btn-danger:hover { background:#8E1B12; border-color:#8E1B12; }
        .btn-danger:disabled:hover { background:var(--neg); border-color:var(--neg); }
        .btn-light { background:#fff; color:var(--ink); border:1px solid #A7B8B4; border-radius:var(--r-sm); }
        .btn-light:hover { background:#EFF4F2; border-color:#6B847E; }
        .btn-light:active { background:#E3ECE9; }
        .page-actions .btn, .form-actions .btn, .row .btn { margin-top:0; }
        .form-actions { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-top:26px; padding-top:20px; border-top:1px solid var(--line-soft); }

        .info-banner { background:#EDF5F3; border:1px solid #B7D3CD; border-radius:14px; padding:14px 18px; margin-bottom:20px; color:#123C34; font-size:13.5px; }
        .info-banner b { font-weight:600; }
        .alert-err { background:#FBECEA; border:1px solid #E2A8A1; border-radius:14px; padding:14px 18px; margin-bottom:20px; color:#7A1F17; font-size:13.5px; }
        .temp { background:#FFF8E1; border:1px solid #E6C766; border-radius:var(--r); padding:18px 22px; margin-bottom:24px; color:#4A3500; }
        .temp b { display:block; margin-bottom:10px; }
        .temp-row { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
        .temp code { font-family:ui-monospace,Consolas,monospace; font-size:18px; font-weight:600; letter-spacing:.04em; background:#fff; border:1px solid #E6C766; border-radius:var(--r-sm); padding:8px 14px; user-select:all; }
        .temp small { display:block; margin-top:10px; color:#5C4600; font-size:12.5px; }
        .temp .btn-sm { margin:0; }
        .err { color:var(--neg); font-size:13px; margin-top:6px; }
        .flash { background:#E1F2E8; color:var(--pos); padding:13px 18px; border-radius:14px; margin-bottom:20px; border:1px solid #9BCBB1; }
        .muted { color:var(--ink-2); }
        .row { display:flex; flex-wrap:wrap; gap:10px; align-items:center; }
        .row input, .row select { width:auto; }
        form.inline { display:inline; }

        .empty-state { padding:44px 24px; text-align:center; }
        .empty-state b { display:block; font-size:15px; color:var(--ink); margin-bottom:6px; }
        .empty-state p { margin:0 auto 18px; max-width:44ch; font-size:13.5px; color:var(--ink-2); }
        .empty-state .btn { margin-top:0; }

        .pager { display:flex; justify-content:space-between; align-items:center; gap:12px 18px; flex-wrap:wrap; padding:14px 20px; border-top:1px solid var(--line-soft); background:var(--surface); font-size:13px; color:var(--ink-2); }
        .pager-left { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
        .pager-size { display:inline-flex; align-items:center; gap:7px; }
        .pager-size label { margin:0; font-size:12.5px; font-weight:400; color:var(--ink-2); }
        .pager-size select { width:auto; min-height:34px; padding:4px 10px; font-size:13px; border-radius:8px; border-color:#B7C4C1; }
        .pager-nav { display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
        .pager-btn { display:inline-flex; align-items:center; justify-content:center; min-width:34px; min-height:34px; padding:4px 11px; border-radius:8px; border:1px solid #C5D0CD; background:#fff; color:var(--ink); font-size:13px; font-weight:500; text-decoration:none; transition:background .12s, border-color .12s; }
        .pager-btn:hover { background:#EDF3F1; border-color:#7E9690; }
        .pager-btn.cur { background:var(--accent); border-color:var(--accent); color:#fff; }
        .pager-btn.off { opacity:.45; pointer-events:none; cursor:not-allowed; }
        .pager-dots { padding:0 4px; color:var(--ink-3); }

        body.guest { min-height:100vh; display:grid; place-items:center; padding:28px; background:var(--deep); }
        .guest-box { width:100%; max-width:420px; }
        .guest-brand { text-align:center; font-size:24px; font-weight:600; margin-bottom:6px; color:#fff; }
        .guest-tag { text-align:center; color:#B9D2CD; font-size:13.5px; margin-bottom:20px; }
        body.guest main { max-width:none; padding:0; }
        body.guest .btn { width:100%; text-align:center; }

        @media (max-width:1024px) {
            main { padding:28px 28px 44px; }
            .app-foot { padding:16px 28px 24px; }
        }
        @media (max-width:860px) {
            .sidebar { inset:0 auto 0 0; border-radius:0 var(--r-lg) var(--r-lg) 0; transform:translateX(-100%); visibility:hidden; box-shadow:6px 0 28px rgba(14,47,42,.28); }
            body.nav-open .sidebar { transform:none; visibility:visible; }
            body.nav-open .scrim { display:block; }
            .rail-btn { display:none; }
            .shell { margin-left:0; }
            .topbar { display:flex; }
            main { padding:20px 16px 36px; }
            .app-foot { padding:14px 16px 24px; }
            .page-head { margin-bottom:20px; padding-bottom:16px; }
            .card { padding:18px 18px; margin-bottom:18px; }
            .card-head { padding:14px 18px; }
            .form-card { padding:20px 18px; }
            th, td { padding:12px 14px; }
            .nav a { min-height:44px; padding:11px 12px; }
            .logout, .btn, .btn-sm, .side-link { min-height:44px; }
            .btn-sm { padding:10px 16px; }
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
        'key'    => '<circle cx="8.5" cy="15.5" r="4.5"/><path d="m12 12 8.5-8.5M17 7l2.5 2.5"/>',
        'out'    => '<path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3M16 8l4 4-4 4M20 12H9"/>',
        'panel'  => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/><path d="m15 9-3 3 3 3"/>',
    ];
    $svg = fn ($k) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ico[$k] . '</svg>';
    $cur = fn ($pattern) => request()->routeIs($pattern) ? 'page' : 'false';
    // Count only deletion requests awaiting this HQ admin's decision, excluding self-submitted ones.
    $menungguKeputusan = ($u && $u->hasRole('hq_admin'))
        ? \App\Models\DeletionRequest::where('status', 'pending')->where('requested_by', '<>', $u->user_id)->count()
        : 0;
@endphp
<body class="{{ auth()->check() ? '' : 'guest' }}">
@auth
    <script>
        if (window.innerWidth > 860 && localStorage.getItem('fg_rail') === '1') {
            document.body.classList.add('rail-collapsed');
        }
    </script>
    <a class="skip" href="#isi">Lewati ke konten</a>
    <div class="scrim" id="scrim"></div>

    <aside class="sidebar" id="sidebar" aria-label="Navigasi samping">
        <div class="logo-row">
            <a class="logo" href="{{ route('dashboard') }}" title="FinGuard">
                <div class="logo-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg></div>
                <div class="logo-text"><div class="logo-name">FinGuard</div><div class="logo-sub">Multi-cabang</div></div>
            </a>
            <button type="button" class="rail-btn" id="rail-toggle" aria-controls="sidebar" aria-expanded="true" aria-label="Ciutkan navigasi" title="Ciutkan navigasi">{!! $svg('panel') !!}</button>
        </div>

        <div class="me" title="{{ $u->name }} ({{ $roleLabel }})">
            <div class="av" aria-hidden="true">{{ $initials }}</div>
            <div class="me-info"><div class="nm">{{ $u->name }}</div><div class="rl">{{ $roleLabel }}@if ($cabangLabel) &middot; {{ $cabangLabel }}@endif</div></div>
        </div>

        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" aria-current="{{ $cur('dashboard') }}" title="Dashboard">{!! $svg('grid') !!}<span class="nav-label">Dashboard</span></a>

            @if ($u->hasRole('staff', 'branch_admin', 'hq_admin'))
                <div class="nav-title">Keuangan</div>
                <a href="{{ route('transactions.index') }}" aria-current="{{ $cur('transactions.index') }}" title="Transaksi">{!! $svg('list') !!}<span class="nav-label">Transaksi</span></a>
            @endif
            @if ($u->hasRole('staff'))
                <a href="{{ route('transactions.create') }}" aria-current="{{ $cur('transactions.create') }}" title="Input Transaksi">{!! $svg('plus') !!}<span class="nav-label">Input Transaksi</span></a>
            @endif
            @if ($u->hasRole('branch_admin', 'hq_admin'))
                <a href="{{ route('approvals.index') }}" aria-current="{{ $cur('approvals.*') }}" title="Persetujuan">{!! $svg('check') !!}<span class="nav-label">Persetujuan</span></a>
                <a href="{{ route('reports.index') }}" aria-current="{{ $cur('reports.*') }}" title="Laporan">{!! $svg('doc') !!}<span class="nav-label">Laporan</span></a>
            @endif

            @if ($u->hasRole('branch_admin', 'hq_admin'))
                <div class="nav-title">Pengelolaan</div>
            @endif
            @if ($u->hasRole('branch_admin'))
                <a href="{{ route('staff.index') }}" aria-current="{{ $cur('staff.*') }}" title="Staf">{!! $svg('users') !!}<span class="nav-label">Staf</span></a>
            @endif
            @if ($u->hasRole('hq_admin'))
                <a href="{{ route('branches.index') }}" aria-current="{{ $cur('branches.*') }}" title="Cabang">{!! $svg('build') !!}<span class="nav-label">Cabang</span></a>
                <a href="{{ route('branch-admins.index') }}" aria-current="{{ $cur('branch-admins.*') }}" title="Admin Cabang">{!! $svg('shield') !!}<span class="nav-label">Admin Cabang</span></a>
                <a href="{{ route('deletion-requests.index') }}" aria-current="{{ $cur('deletion-requests.*') }}" title="Permintaan Hapus">{!! $svg('trash') !!}<span class="nav-label">Permintaan Hapus</span>@if ($menungguKeputusan > 0) <span class="nav-n" aria-label="{{ $menungguKeputusan }} menunggu keputusan Anda">{{ $menungguKeputusan }}</span>@endif</a>
            @endif

            @if ($u->hasRole('auditor'))
                <div class="nav-title">Pengawasan</div>
                <a href="{{ route('audit.index') }}" aria-current="{{ $cur('audit.*') }}" title="Audit Log">{!! $svg('search') !!}<span class="nav-label">Audit Log</span></a>
            @endif
        </nav>

        <div class="side-foot">
            <a class="side-link" href="{{ route('account.password.edit') }}" title="Ganti kata sandi">{!! $svg('key') !!}<span class="side-foot-label">Ganti kata sandi</span></a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout" title="Keluar dari akun">{!! $svg('out') !!}<span class="side-foot-label">Keluar dari akun</span></button>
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
        <footer class="app-foot">
            <span>FinGuard &middot; Sistem keuangan multi-cabang</span>
            <span>{{ $roleLabel }}@if ($cabangLabel) &middot; {{ $cabangLabel }}@endif</span>
        </footer>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('menu-btn'), scrim = document.getElementById('scrim');
            function setMobile(open) {
                document.body.classList.toggle('nav-open', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            btn.addEventListener('click', function () { setMobile(!document.body.classList.contains('nav-open')); });
            scrim.addEventListener('click', function () { setMobile(false); btn.focus(); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && document.body.classList.contains('nav-open')) { setMobile(false); btn.focus(); }
            });

            var railBtn = document.getElementById('rail-toggle');
            function syncRail() {
                var collapsed = document.body.classList.contains('rail-collapsed');
                railBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                railBtn.setAttribute('aria-label', collapsed ? 'Perluas navigasi' : 'Ciutkan navigasi');
                railBtn.setAttribute('title', collapsed ? 'Perluas navigasi' : 'Ciutkan navigasi');
            }
            syncRail();
            railBtn.addEventListener('click', function () {
                var collapsed = document.body.classList.toggle('rail-collapsed');
                try { localStorage.setItem('fg_rail', collapsed ? '1' : '0'); } catch (e) {}
                syncRail();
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
