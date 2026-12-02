<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak | FinGuard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --ground:#F4F6F4; --panel:#fff; --ink:#10201D; --ink-2:#445652; --line:#DCE3E1; --accent:#0E6B5C; --accent-d:#0B5A4D; --neg:#B42318; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; display:grid; place-items:center; padding:28px; background:var(--ground); color:var(--ink); font-family:'IBM Plex Sans','Segoe UI',system-ui,sans-serif; font-size:14px; line-height:1.55; }
        main { width:100%; max-width:480px; background:var(--panel); border:1px solid var(--line); border-radius:20px; padding:36px; }
        .code { display:inline-block; padding:4px 12px; border-radius:999px; background:#FBE4E1; color:var(--neg); font-size:12.5px; font-weight:600; margin-bottom:16px; }
        h1 { margin:0 0 10px; font-size:24px; font-weight:600; letter-spacing:-.02em; }
        p { margin:0 0 26px; color:var(--ink-2); }
        a.btn { display:inline-flex; align-items:center; min-height:44px; padding:10px 22px; border-radius:999px; background:var(--accent); color:#fff; text-decoration:none; font-weight:500; cursor:pointer; }
        a.btn:hover { background:var(--accent-d); }
        a.btn:focus-visible { outline:2px solid var(--accent); outline-offset:2px; }
        footer { margin-top:26px; padding-top:16px; border-top:1px solid #E9EEEC; font-size:12.5px; color:var(--ink-2); }
    </style>
</head>
<body>
    <main>
        <span class="code">403</span>
        <h1>Akses ditolak</h1>
        <p>{{ $exception->getMessage() ?: 'Peran atau cabang akun Anda tidak memiliki izin untuk membuka halaman atau menjalankan tindakan ini.' }}</p>
        <a class="btn" href="{{ url('/') }}">Kembali ke Dashboard</a>
        <footer>FinGuard &middot; Sistem keuangan multi-cabang</footer>
    </main>
</body>
</html>
