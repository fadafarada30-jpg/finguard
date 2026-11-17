<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kata sandi baru | FinGuard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @include('auth-style')
</head>
<body>
<div class="split">
    @include('auth-side')

    <main class="pane">
        <form class="lg {{ $errors->any() ? 'shake' : '' }}" method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <p class="eyebrow">Pemulihan akun</p>
            <h1>Kata sandi baru</h1>
            <p class="sub">Buat kata sandi baru untuk akun Anda.</p>

            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <label class="lbl" for="email">Email</label>
            <div class="field">
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="username" required>
            </div>

            <label class="lbl" for="password">Kata sandi baru</label>
            <div class="field">
                <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" aria-describedby="pw-hint" autofocus>
            </div>
            <p class="hint" id="pw-hint">Minimal 8 karakter.</p>

            <label class="lbl" for="password_confirmation">Ulangi kata sandi baru</label>
            <div class="field">
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>

            <button class="go" type="submit" id="go" data-label="Simpan kata sandi baru"><span id="go-label">Simpan kata sandi baru</span></button>
            <a class="back" href="{{ url('/login') }}">Kembali ke halaman masuk</a>
        </form>
    </main>
</div>
<script>
    (function () {
        var f = document.querySelector('form'), b = document.getElementById('go'), l = document.getElementById('go-label');
        window.addEventListener('pageshow', function (e) { if (e.persisted) { b.disabled = false; l.textContent = b.getAttribute('data-label'); } });
        f.addEventListener('submit', function () { b.disabled = true; l.textContent = 'Memproses...'; });
    })();
</script>
</body>
</html>
