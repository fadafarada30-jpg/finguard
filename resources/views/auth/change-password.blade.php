<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ganti kata sandi | FinGuard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @include('auth-style')
</head>
<body>
<div class="split">
    @include('auth-side')

    <main class="pane">
        <form class="lg {{ $errors->any() ? 'shake' : '' }}" method="POST" action="{{ route('account.password.update') }}" id="pw-form" novalidate>
            @csrf
            @if ($forced)
                <p class="notice-tag">Wajib sebelum melanjutkan</p>
            @endif
            <h1>Ganti kata sandi</h1>
            <p class="sub">
                @if ($forced)
                    Sandi Anda dibuat sementara oleh admin. Buat sandi baru yang hanya Anda yang tahu.
                @else
                    Masukkan sandi saat ini, lalu buat sandi baru.
                @endif
            </p>

            @if (session('status'))
                <div class="alert ok" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <label class="lbl" for="current_password">{{ $forced ? 'Sandi sementara' : 'Sandi saat ini' }}</label>
            <div class="field">
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" required autofocus>
            </div>

            <label class="lbl" for="password">Sandi baru</label>
            <div class="field">
                <input id="password" name="password" type="password" autocomplete="new-password" required minlength="10" aria-describedby="pw-hint">
            </div>
            <p class="hint" id="pw-hint">Minimal 10 karakter, memuat huruf besar, huruf kecil, angka, dan simbol. Tidak boleh sama dengan 5 sandi terakhir.</p>

            <label class="lbl" for="password_confirmation">Ulangi sandi baru</label>
            <div class="field">
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>

            <button class="go" type="submit" id="go" data-label="Simpan sandi baru"><span id="go-label">Simpan sandi baru</span></button>
        </form>

        <div class="lg" style="margin-top:6px">
            @if ($forced)
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="back" style="background:none;border:0;padding:0;font:inherit;font-weight:600">Keluar</button>
                </form>
            @else
                <a class="back" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
            @endif
        </div>
    </main>
</div>
<script>
    (function () {
        var f = document.getElementById('pw-form'), b = document.getElementById('go'), l = document.getElementById('go-label');
        window.addEventListener('pageshow', function (e) { if (e.persisted) { b.disabled = false; l.textContent = b.getAttribute('data-label'); } });
        f.addEventListener('submit', function () { b.disabled = true; l.textContent = 'Memproses...'; });
    })();
</script>
</body>
</html>
