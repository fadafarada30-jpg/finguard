{{-- Dashboard Admin Cabang. Variabel dari DashboardController: $income, $expense, $pending
     (sudah dibatasi ke cabang admin ini oleh BranchScope). --}}
@php
    $user = $user ?? auth()->user();
    $rp   = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $inc  = (float) ($income ?? 0);
    $exp  = (float) ($expense ?? 0);
    $net  = $inc - $exp;
    $pend = (int) ($pending ?? 0);
    $cab  = $user->branch?->branch_name ?? 'Cabang Anda';

    $ratio = $inc > 0 ? $exp / $inc * 100 : ($exp > 0 ? 100 : 0);
    $barW  = min(100, round($ratio));
    $tone  = $ratio > 90 ? 'bad' : ($ratio > 70 ? 'warn' : '');

    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bln  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $now  = now()->timezone('Asia/Jakarta');
    $tanggal = $hari[$now->dayOfWeek] . ', ' . $now->day . ' ' . $bln[$now->month] . ' ' . $now->year;
@endphp

@include('dashboard-style')

<div class="d-head">
    <div>
        <h1>Dashboard</h1>
        <div class="d-meta">{{ $tanggal }} &middot; {{ $cab }} &middot; hanya transaksi yang sudah disetujui</div>
    </div>
    <div class="d-actions">
        <a class="d-btn pri" href="{{ route('approvals.index') }}">Persetujuan @if ($pend > 0)<span class="n">{{ $pend }}</span>@endif</a>
        <a class="d-btn" href="{{ route('reports.index') }}">Laporan</a>
        <a class="d-btn" href="{{ route('staff.index') }}">Staf</a>
    </div>
</div>

<div class="d-kpis">
    <div class="d-kpi"><div class="l">Pemasukan</div><div class="v" data-count="{{ $inc }}" data-fmt="rp">{{ $rp($inc) }}</div><div class="n">{{ $cab }}</div></div>
    <div class="d-kpi"><div class="l">Pengeluaran</div><div class="v" data-count="{{ $exp }}" data-fmt="rp">{{ $rp($exp) }}</div><div class="n">{{ $cab }}</div></div>
    <div class="d-kpi hero {{ $net >= 0 ? '' : 'bad' }}"><div class="l">Saldo</div><div class="v {{ $net >= 0 ? 'pos' : 'neg' }}" data-count="{{ $net }}" data-fmt="rp">{{ $rp($net) }}</div><div class="n">{{ $net >= 0 ? 'Surplus' : 'Defisit' }}</div></div>
    <div class="d-kpi"><div class="l">Menunggu persetujuan Anda</div><div class="v" data-count="{{ $pend }}" data-fmt="int">{{ $pend }}</div>
        <div class="n">@if ($pend > 0)<a href="{{ route('approvals.index') }}">Tinjau sekarang</a>@else Tidak ada antrean @endif</div></div>
</div>

<div class="d-grid even">
    <section class="d-panel">
        <div class="d-ph"><h2>Rasio pengeluaran</h2><span>Pengeluaran terhadap pemasukan</span></div>
        <div class="d-pb">
            <div class="d-big">{{ round($ratio) }}%</div>
            <div class="d-sub">
                @if ($inc <= 0 && $exp <= 0) Belum ada transaksi yang disetujui.
                @elseif ($ratio > 100) Pengeluaran melebihi pemasukan.
                @else Pengeluaran memakai {{ round($ratio) }}% dari pemasukan. @endif
            </div>
            <div class="d-track {{ $tone }}"><i style="width:{{ $barW }}%"></i></div>
            <div class="d-trio">
                <div><span>Pemasukan</span><b>{{ $rp($inc) }}</b></div>
                <div><span>Pengeluaran</span><b>{{ $rp($exp) }}</b></div>
                <div><span>Sisa</span><b class="{{ $net >= 0 ? 'pos' : 'neg' }}">{{ $rp($net) }}</b></div>
            </div>
        </div>
    </section>

    <section class="d-panel">
        <div class="d-ph"><h2>Alur persetujuan</h2><span>Posisi Anda</span></div>
        <ol class="d-list">
            <li><b>Staf menginput transaksi</b><small>Hanya staf yang boleh menginput.</small></li>
            <li><b>Anda meninjau dan menyetujui</b><small>Transaksi tidak bisa diedit, hanya di-void dengan alasan.</small></li>
            <li><b>Nominal di atas batas diteruskan ke Admin Pusat</b><small>Tidak bisa dilewati.</small></li>
            <li><b>Tercatat di laporan</b><small>Masuk ke angka di dashboard ini.</small></li>
        </ol>
    </section>
</div>
