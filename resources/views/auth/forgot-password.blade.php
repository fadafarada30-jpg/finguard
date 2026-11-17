<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa kata sandi | FinGuard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @include('auth-style')
</head>
<body>
<div class="split">
    @include('auth-side')

    <main class="pane">
        <form class="lg {{ $errors->any() ? 'shake' : '' }}" method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf
            <p class="eyebrow">Pemulihan akun</p>
            <h1>Lupa kata sandi</h1>
            <p class="sub">Masukkan email akun Anda. Tautan untuk membuat kata sandi baru akan dikirim ke sana.</p>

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

            <button class="go" type="submit" id="go" data-label="Kirim tautan reset"><span id="go-label">Kirim tautan reset</span></button>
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
