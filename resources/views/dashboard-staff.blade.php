{{-- Dashboard Staf. Variabel dari DashboardController: $income, $expense, $pending
     (dibatasi ke cabang staf ini oleh BranchScope). --}}
@php
    $user = $user ?? auth()->user();
    $rp   = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $inc  = (float) ($income ?? 0);
    $exp  = (float) ($expense ?? 0);
    $net  = $inc - $exp;
    $pend = (int) ($pending ?? 0);
    $cab  = $user->branch?->branch_name ?? 'Cabang Anda';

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
        <a class="d-btn pri" href="{{ route('transactions.create') }}">Input transaksi</a>
        <a class="d-btn" href="{{ route('transactions.index') }}">Lihat transaksi</a>
    </div>
</div>

<div class="d-kpis">
    <div class="d-kpi"><div class="l">Pemasukan</div><div class="v" data-count="{{ $inc }}" data-fmt="rp">{{ $rp($inc) }}</div><div class="n">{{ $cab }}</div></div>
    <div class="d-kpi"><div class="l">Pengeluaran</div><div class="v" data-count="{{ $exp }}" data-fmt="rp">{{ $rp($exp) }}</div><div class="n">{{ $cab }}</div></div>
    <div class="d-kpi hero {{ $net >= 0 ? '' : 'bad' }}"><div class="l">Saldo</div><div class="v {{ $net >= 0 ? 'pos' : 'neg' }}" data-count="{{ $net }}" data-fmt="rp">{{ $rp($net) }}</div><div class="n">{{ $net >= 0 ? 'Surplus' : 'Defisit' }}</div></div>
    <div class="d-kpi"><div class="l">Menunggu persetujuan</div><div class="v" data-count="{{ $pend }}" data-fmt="int">{{ $pend }}</div><div class="n">{{ $pend > 0 ? 'Menunggu admin' : 'Tidak ada antrean' }}</div></div>
</div>

<div class="d-grid even">
    <section class="d-panel">
        <div class="d-ph"><h2>Perjalanan sebuah transaksi</h2><span>Dari input sampai laporan</span></div>
        <ol class="d-list">
            <li><b>Anda menginput transaksi</b><small>Isi jenis, nominal, dan keterangan dengan teliti.</small></li>
            <li><b>Admin cabang meninjau</b><small>Nominal di atas batas diteruskan ke Admin Pusat.</small></li>
            <li><b>Disetujui, lalu tercatat</b><small>Baru dihitung di angka dashboard.</small></li>
            <li><b>Salah input? Di-void dengan alasan</b><small>Tidak ada edit atau hapus. Jejaknya tersimpan.</small></li>
        </ol>
    </section>

    <section class="d-panel">
        <div class="d-ph"><h2>Aturan main</h2><span>Supaya data tetap bisa dipercaya</span></div>
        <ul class="d-list">
            <li><b>Tidak bisa diedit atau dihapus</b><small>Hanya bisa di-void dengan alasan.</small></li>
            <li><b>Hanya staf yang menginput</b><small>Admin tidak membuat transaksi, supaya tugas terpisah.</small></li>
            <li><b>Hanya data cabang Anda</b><small>Cabang lain tidak terlihat, termasuk lewat ubah URL.</small></li>
        </ul>
    </section>
</div>
