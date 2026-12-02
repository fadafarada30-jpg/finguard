@php
    $user   = $user ?? auth()->user();
    $fail   = (int) ($failedLogins ?? 0);
    $deny   = (int) ($deniedAccess ?? 0);
    $locked = (int) ($lockedAccounts ?? 0);
    $alert  = $fail + $deny + $locked > 0;

    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bln  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $now  = now()->timezone('Asia/Jakarta');
    $tanggal = $hari[$now->dayOfWeek] . ', ' . $now->day . ' ' . $bln[$now->month] . ' ' . $now->year;
@endphp

@include('dashboard-style')

<div class="d-head">
    <div>
        <h1>Pengawasan Keamanan</h1>
        <div class="d-meta">{{ $tanggal }} &middot; Auditor &middot; akses baca jejak audit tanpa data nominal transaksi</div>
    </div>
</div>

<div class="d-status {{ $alert ? 'warn' : 'ok' }}" role="status">
    <div class="d-status-main">
        <span class="dot" aria-hidden="true"></span>
        <div>
            <b>{{ $alert ? 'Ada kejadian keamanan yang perlu diperiksa' : 'Tidak ada kejadian mencurigakan dalam 24 jam terakhir' }}</b>
            <span>
                @if ($alert)
                    Tercatat {{ $fail }} login gagal, {{ $deny }} akses ditolak, dan {{ $locked }} akun terkunci. Periksa detail pelaku, waktu, dan IP di Audit Log.
                @else
                    Tidak ada login gagal, percobaan akses ditolak, maupun akun terkunci saat ini.
                @endif
            </span>
        </div>
    </div>
    <a class="d-btn pri" href="{{ route('audit.index') }}">Buka Audit Log</a>
</div>

<section class="d-strip" aria-label="Ringkasan kejadian 24 jam">
    <div>
        <div class="l">Login gagal (24 jam)</div>
        <div class="v">{{ $fail }}</div>
        <div class="n">{{ $fail > 0 ? 'Periksa alamat IP dan email tujuan' : 'Tidak ada kejadian' }}</div>
    </div>
    <div>
        <div class="l">Akses ditolak (24 jam)</div>
        <div class="v">{{ $deny }}</div>
        <div class="n">{{ $deny > 0 ? 'Percobaan melewati batas hak akses' : 'Tidak ada kejadian' }}</div>
    </div>
    <div>
        <div class="l">Akun terkunci saat ini</div>
        <div class="v">{{ $locked }}</div>
        <div class="n">{{ $locked > 0 ? 'Butuh tindak lanjut admin' : 'Tidak ada akun terkunci' }}</div>
    </div>
</section>

<section class="d-panel">
    <div class="d-ph"><h2>Prinsip audit log</h2><span>Batasan akses pengawasan</span></div>
    <ul class="d-list cols">
        <li><b>Hanya bisa ditambah</b><small>Catatan audit tidak bisa diedit atau dihapus karena dijaga trigger database.</small></li>
        <li><b>Tanpa nominal transaksi</b><small>Yang dicatat adalah pelaku, aksi, waktu, IP, dan hasilnya.</small></li>
        <li><b>Pemisahan tugas</b><small>Auditor membaca jejak keamanan tanpa wewenang mengubah data operasional.</small></li>
        <li><b>Percobaan tembus tercatat</b><small>Upaya membuka data cabang lain atau menaikkan peran dicatat sebagai akses ditolak.</small></li>
    </ul>
</section>
