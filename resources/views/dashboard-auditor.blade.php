{{-- Dashboard Auditor. TANPA nominal: auditor tidak punya akses transaksi.
     Variabel dari DashboardController: $failedLogins, $deniedAccess, $lockedAccounts --}}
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
        <h1>Dashboard</h1>
        <div class="d-meta">{{ $tanggal }} &middot; Auditor &middot; akses baca jejak audit, tanpa data transaksi</div>
    </div>
    <div class="d-actions">
        <a class="d-btn pri" href="{{ route('audit.index') }}">Buka Audit Log</a>
    </div>
</div>

<div class="d-kpis" style="--c:3">
    <div class="d-kpi"><div class="l">Login gagal (24 jam)</div><div class="v" data-count="{{ $fail }}" data-fmt="int">{{ $fail }}</div><div class="n">{{ $fail > 0 ? 'Perlu dicek' : 'Tidak ada' }}</div></div>
    <div class="d-kpi"><div class="l">Akses ditolak (24 jam)</div><div class="v" data-count="{{ $deny }}" data-fmt="int">{{ $deny }}</div><div class="n">{{ $deny > 0 ? 'Percobaan melewati batas hak akses' : 'Tidak ada' }}</div></div>
    <div class="d-kpi"><div class="l">Akun terkunci saat ini</div><div class="v" data-count="{{ $locked }}" data-fmt="int">{{ $locked }}</div><div class="n">{{ $locked > 0 ? 'Butuh tindak lanjut' : 'Tidak ada' }}</div></div>
</div>

<div class="d-status {{ $alert ? 'warn' : 'ok' }}">
    <span class="dot"></span>
    <div>
        <b>{{ $alert ? 'Ada kejadian yang perlu diperiksa' : 'Tidak ada kejadian mencurigakan' }}</b>
        <span>
            @if ($alert)
                {{ $fail }} login gagal, {{ $deny }} akses ditolak, {{ $locked }} akun terkunci. Buka Audit Log untuk melihat siapa, kapan, dan dari cabang mana.
            @else
                Tidak ada login gagal, akses ditolak, maupun akun terkunci dalam 24 jam terakhir.
            @endif
        </span>
    </div>
</div>

<section class="d-panel">
    <div class="d-ph"><h2>Prinsip audit log</h2><span>Kenapa jejak ini bisa dipercaya</span></div>
    <ul class="d-list cols">
        <li><b>Hanya bisa ditambah</b><small>Tidak ada edit atau hapus. Dijaga trigger di database.</small></li>
        <li><b>Tanpa nominal</b><small>Yang dicatat siapa, apa, kapan, dan hasilnya. Bukan angka transaksi.</small></li>
        <li><b>Pemisahan tugas</b><small>Auditor memeriksa dan tidak mengubah. Tanpa akses ke transaksi.</small></li>
        <li><b>Percobaan tembus tercatat</b><small>Mengintip data cabang lain atau menaikkan peran muncul sebagai akses ditolak.</small></li>
    </ul>
</section>
