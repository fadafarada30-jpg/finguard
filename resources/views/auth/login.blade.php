<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | FinGuard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @include('auth-style')
</head>
<body>
<div class="split">
    @include('auth-side')

    <main class="pane">
        <form class="lg {{ $errors->any() ? 'shake' : '' }}" method="POST" action="{{ route('login.attempt') }}" id="login-form" novalidate>
            @csrf
            <p class="eyebrow">Selamat datang</p>
            <h1>Masuk ke akun Anda</h1>
            <p class="sub">Masukkan email dan kata sandi akun Anda.</p>

            @if (session('status'))
                <div class="alert ok" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif


            <label class="lbl" for="email">Email</label>
            <div class="field">
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="username" required autofocus>
            </div>

            <label class="lbl" for="password">Kata sandi</label>
            <div class="field has-btn">
                <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button type="button" class="show" id="pw-toggle" aria-controls="password" aria-pressed="false">Lihat</button>
            </div>
            <div class="row-end"><a class="link" href="{{ route('password.request') }}">Lupa kata sandi?</a></div>

            <button class="go" type="submit" id="login-btn"><span id="login-label">Masuk</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
            <p class="help">Akun dibuat oleh admin. Belum punya akun? Minta ke admin Anda.</p>
        </form>
    </main>
</div>

<script>
    (function () {
        var pw = document.getElementById('password'), t = document.getElementById('pw-toggle');
        t.addEventListener('click', function () {
            var show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            t.textContent = show ? 'Sembunyikan' : 'Lihat';
            t.setAttribute('aria-pressed', show ? 'true' : 'false');
        });


        var b = document.getElementById('login-btn'), l = document.getElementById('login-label');
        window.addEventListener('pageshow', function (e) { if (e.persisted) { b.disabled = false; l.textContent = 'Masuk'; } });
        document.getElementById('login-form').addEventListener('submit', function () { b.disabled = true; l.textContent = 'Memeriksa...'; });
    })();
</script>
</body>
</html>
