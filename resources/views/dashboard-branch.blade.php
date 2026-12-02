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
        <h1>Ringkasan {{ $cab }}</h1>
        <div class="d-meta">{{ $tanggal }} &middot; hanya transaksi disetujui di cabang Anda</div>
    </div>
    <div class="d-actions">
        <a class="d-btn" href="{{ route('reports.index') }}">Laporan bulanan</a>
        <a class="d-btn" href="{{ route('staff.index') }}">Kelola staf</a>
    </div>
</div>

<div class="d-band">
    <section class="d-ledger" aria-label="Posisi kas cabang">
        <div class="d-focal {{ $net >= 0 ? '' : 'bad' }}">
            <div class="l">Saldo cabang</div>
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
                <div class="n">Transaksi disetujui</div>
            </div>
            <div class="d-cell">
                <div class="l">Pengeluaran</div>
                <div class="v">{{ $rp($exp) }}</div>
                <div class="n">Transaksi disetujui</div>
            </div>
        </div>
    </section>

    <section class="d-queue {{ $pend > 0 ? 'has-items' : '' }}" aria-label="Antrean persetujuan cabang">
        <div class="d-queue-top">
            <div>
                <div class="l">Menunggu persetujuan Anda</div>
                <div class="v">{{ $pend }}</div>
                <div class="n">
                    @if ($pend > 0)
                        Tinjau transaksi staf agar masuk ke laporan cabang.
                    @else
                        Tidak ada transaksi yang menunggu keputusan Anda.
                    @endif
                </div>
            </div>
            <span class="d-tag {{ $pend > 0 ? 'warn' : 'ok' }}">{{ $pend > 0 ? 'Perlu tindakan' : 'Antrean kosong' }}</span>
        </div>
        <div class="d-queue-act">
            <a class="d-btn {{ $pend > 0 ? 'pri' : '' }}" href="{{ route('approvals.index') }}">
                {{ $pend > 0 ? 'Tinjau persetujuan' : 'Lihat persetujuan' }}
                @if ($pend > 0)<span class="n">{{ $pend }}</span>@endif
            </a>
            <a class="d-btn" href="{{ route('transactions.index') }}">Semua transaksi</a>
        </div>
    </section>
</div>

<div class="d-grid ratio">
    <section class="d-panel">
        <div class="d-ph"><h2>Seberapa besar pengeluaran dibanding pemasukan?</h2><span>Rasio pengeluaran cabang</span></div>
        <div class="d-pb">
            <div class="d-big">{{ round($ratio) }}%</div>
            <div class="d-sub">
                @if ($inc <= 0 && $exp <= 0) Belum ada transaksi yang disetujui di cabang ini.
                @elseif ($ratio > 100) Pengeluaran melebihi pemasukan.
                @else Pengeluaran memakai {{ round($ratio) }}% dari pemasukan cabang. @endif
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
        <div class="d-ph"><h2>Alur persetujuan</h2><span>Wewenang Admin Cabang</span></div>
        <ol class="d-list">
            <li><b>Staf menginput transaksi</b><small>Hanya staf yang boleh mencatat transaksi baru.</small></li>
            <li><b>Anda meninjau dan menyetujui</b><small>Transaksi tidak bisa diedit, hanya di-void dengan alasan.</small></li>
            <li><b>Nominal di atas batas ke Admin Pusat</b><small>Otorisasi berjenjang dijaga otomatis oleh sistem.</small></li>
            <li><b>Masuk ke laporan cabang</b><small>Hanya transaksi disetujui yang dihitung di saldo.</small></li>
        </ol>
    </section>
</div>
