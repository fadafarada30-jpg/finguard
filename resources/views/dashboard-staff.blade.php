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
        <h1>Pencatatan {{ $cab }}</h1>
        <div class="d-meta">{{ $tanggal }} &middot; hanya transaksi disetujui di cabang Anda</div>
    </div>
    <div class="d-actions">
        <a class="d-btn" href="{{ route('transactions.index') }}">Daftar transaksi</a>
        <a class="d-btn pri" href="{{ route('transactions.create') }}">Input transaksi</a>
    </div>
</div>

<div class="d-band">
    <section class="d-ledger" aria-label="Posisi kas cabang">
        <div class="d-focal {{ $net >= 0 ? '' : 'bad' }}">
            <div class="l">Saldo tercatat</div>
            <div class="v">{{ $rp($net) }}</div>
            <div class="n">
                <span class="d-tag">{{ $net >= 0 ? 'Surplus' : 'Defisit' }}</span>
                <span>{{ $cab }}</span>
            </div>
        </div>
        <div class="d-subgrid">
            <div class="d-cell">
                <div class="l">Pemasukan</div>
                <div class="v">{{ $rp($inc) }}</div>
                <div class="n">Sudah disetujui</div>
            </div>
            <div class="d-cell">
                <div class="l">Pengeluaran</div>
                <div class="v">{{ $rp($exp) }}</div>
                <div class="n">Sudah disetujui</div>
            </div>
        </div>
    </section>

    <section class="d-queue {{ $pend > 0 ? 'has-items' : '' }}" aria-label="Status pengajuan transaksi">
        <div class="d-queue-top">
            <div>
                <div class="l">Menunggu persetujuan admin</div>
                <div class="v">{{ $pend }}</div>
                <div class="n">
                    @if ($pend > 0)
                        Transaksi akan masuk ke saldo setelah disetujui admin.
                    @else
                        Semua transaksi yang diinput sudah diproses.
                    @endif
                </div>
            </div>
            <span class="d-tag {{ $pend > 0 ? 'warn' : 'ok' }}">{{ $pend > 0 ? 'Menunggu' : 'Selesai' }}</span>
        </div>
        <div class="d-queue-act">
            <a class="d-btn pri" href="{{ route('transactions.create') }}">Input transaksi baru</a>
            <a class="d-btn" href="{{ route('transactions.index') }}">Lihat riwayat</a>
        </div>
    </section>
</div>

<div class="d-grid ratio">
    <section class="d-panel">
        <div class="d-ph"><h2>Alur transaksi</h2><span>Dari pencatatan sampai laporan</span></div>
        <ol class="d-list">
            <li><b>Anda menginput transaksi</b><small>Pastikan kategori, nominal, dan tanggal sesuai bukti.</small></li>
            <li><b>Admin meninjau nominal di atas batas</b><small>Nominal besar diteruskan ke Admin Pusat.</small></li>
            <li><b>Disetujui, lalu tercatat</b><small>Baru dihitung pada angka saldo di atas.</small></li>
            <li><b>Salah input? Di-void dengan alasan</b><small>Tidak ada edit atau hapus; jejaknya tersimpan.</small></li>
        </ol>
    </section>

    <section class="d-panel">
        <div class="d-ph"><h2>Batasan pencatatan</h2><span>Menjaga integritas data cabang</span></div>
        <ul class="d-list">
            <li><b>Tidak bisa diedit atau dihapus</b><small>Koreksi dilakukan lewat pembatalan (void) oleh Admin Cabang.</small></li>
            <li><b>Pemisahan tugas</b><small>Staf menginput transaksi; admin menyetujui dan mengawasi.</small></li>
            <li><b>Hanya data cabang Anda</b><small>Transaksi cabang lain tidak dapat dibuka.</small></li>
        </ul>
    </section>
</div>
