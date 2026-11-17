{{-- Dashboard Admin Pusat. Variabel dari DashboardController:
     $income, $expense, $pending (yang harus diputuskan Admin Pusat), $pendingBranch (menunggu Admin Cabang), $perBranch (tiap baris: branch_name, income, expense) --}}
@php
    $user = $user ?? auth()->user();
    $rp   = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $jt   = fn ($n) => $n >= 1000000 ? number_format($n / 1000000, 0, ',', '.') . ' jt' : number_format($n / 1000, 0, ',', '.') . ' rb';
    $inc  = (float) ($income ?? 0);
    $exp  = (float) ($expense ?? 0);
    $net  = $inc - $exp;
    $pend = (int) ($pending ?? 0);
    $pendBr = (int) ($pendingBranch ?? 0);

    $branches = [];
    foreach (($perBranch ?? []) as $r) {
        $branches[] = ['name' => data_get($r, 'branch_name'), 'income' => (float) data_get($r, 'income'), 'expense' => (float) data_get($r, 'expense')];
    }
    $totInc = array_sum(array_column($branches, 'income'));
    $totExp = array_sum(array_column($branches, 'expense'));
    $maxInc = max(1, max(array_column($branches, 'income') ?: [1]));
    $ratioAll = $totInc > 0 ? round($totExp / $totInc * 100) : 0;
    $topBranch = null;
    foreach ($branches as $b) { if ($topBranch === null || $b['income'] > $topBranch['income']) $topBranch = $b; }
    $deficit = array_values(array_map(fn ($b) => $b['name'], array_filter($branches, fn ($b) => $b['expense'] > $b['income'])));
    $rows = array_map(fn ($b) => ['label' => $b['name'], 'a' => $b['income'], 'b' => $b['expense'], 'va' => $jt($b['income']), 'vb' => $jt($b['expense'])], $branches);

    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bln  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $now  = now()->timezone('Asia/Jakarta');
    $tanggal = $hari[$now->dayOfWeek] . ', ' . $now->day . ' ' . $bln[$now->month] . ' ' . $now->year;
@endphp

@include('dashboard-style')

<div class="d-head">
    <div>
        <h1>Dashboard</h1>
        <div class="d-meta">{{ $tanggal }} &middot; Semua cabang &middot; hanya transaksi yang sudah disetujui</div>
    </div>
</div>

<div class="d-kpis">
    <div class="d-kpi">
        <div class="d-kh"><span class="d-ic t-in"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v12M7 11l5 5 5-5M5 20h14"/></svg></span><span class="d-tag">{{ count($branches) }} cabang</span></div>
        <div class="l">Pemasukan</div><div class="v" data-count="{{ $inc }}" data-fmt="rp">{{ $rp($inc) }}</div><div class="n">Seluruh cabang</div>
    </div>
    <div class="d-kpi">
        <div class="d-kh"><span class="d-ic t-out"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20V8M7 13l5-5 5 5M5 4h14"/></svg></span><span class="d-tag">{{ $ratioAll }}% dari pemasukan</span></div>
        <div class="l">Pengeluaran</div><div class="v" data-count="{{ $exp }}" data-fmt="rp">{{ $rp($exp) }}</div><div class="n">Seluruh cabang</div>
    </div>
    <div class="d-kpi hero {{ $net >= 0 ? '' : 'bad' }}">
        <div class="d-kh"><span class="d-ic t-net"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6-6 4 4 7-8M14 7h6v6"/></svg></span><span class="d-tag">{{ $net >= 0 ? 'Surplus' : 'Defisit' }}</span></div>
        <div class="l">Saldo</div><div class="v {{ $net >= 0 ? 'pos' : 'neg' }}" data-count="{{ $net }}" data-fmt="rp">{{ $rp($net) }}</div><div class="n">Pemasukan dikurangi pengeluaran</div>
    </div>
    <div class="d-kpi">
        <div class="d-kh"><span class="d-ic t-pend"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><span class="d-tag {{ $pend > 0 ? 'warn' : '' }}">{{ $pend > 0 ? 'Perlu tindakan' : 'Antrean kosong' }}</span></div>
        <div class="l">Menunggu persetujuan</div><div class="v" data-count="{{ $pend }}" data-fmt="int">{{ $pend }}</div>
        <div class="n">@if ($pend > 0)<a href="{{ route('approvals.index') }}">Tinjau sekarang</a>@else Tidak ada yang perlu Anda putuskan @endif</div>
        @if ($pendBr > 0)<div class="n">{{ $pendBr }} lainnya menunggu Admin Cabang</div>@endif
    </div>
</div>

<div class="d-quick">
    <span>Aksi cepat</span>
    <div class="d-actions">
        <a class="d-btn" href="{{ route('reports.index') }}">Laporan</a>
        <a class="d-btn" href="{{ route('approvals.index') }}">Persetujuan @if ($pend > 0)<span class="n">{{ $pend }}</span>@endif</a>
        <a class="d-btn" href="{{ route('branch-admins.index') }}">Admin Cabang</a>
        <a class="d-btn pri" href="{{ route('branches.create') }}">Tambah cabang</a>
    </div>
</div>

@if (count($branches))
    <div class="d-grid">
        <section class="d-panel">
            <div class="d-ph"><h2>Pemasukan dan pengeluaran per cabang</h2><span>Disetujui saja</span></div>
            <div class="d-pb">@include('dashboard-bars', ['rows' => $rows])</div>
        </section>

        <div class="d-stack">
            <section class="d-panel">
                <div class="d-ph"><h2>Porsi pemasukan</h2><span>Dari total seluruh cabang</span></div>
                <div class="d-pb">
                    @foreach ($branches as $b)
                        <div class="d-share">
                            <div class="top"><span title="{{ $b['name'] }}">{{ $b['name'] }}</span><span>{{ round($b['income'] / max(1, $totInc) * 100) }}%</span></div>
                            <span class="d-bar"><i style="width:{{ round($b['income'] / $maxInc * 100) }}%"></i></span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="d-panel">
                <div class="d-ph"><h2>Temuan</h2><span>Dihitung dari angka di sini</span></div>
                <ul class="d-list">
                    @if ($topBranch)<li><b>Pemasukan terbesar: {{ $topBranch['name'] }}</b><small>{{ round($topBranch['income'] / max(1, $totInc) * 100) }}% dari total pemasukan seluruh cabang.</small></li>@endif
                    <li><b>Pengeluaran memakai {{ $ratioAll }}% dari pemasukan</b><small>Seluruh cabang, transaksi disetujui.</small></li>
                    <li><b>{{ count($deficit) ? 'Cabang defisit: ' . implode(', ', $deficit) : 'Tidak ada cabang defisit' }}</b><small>{{ count($deficit) ? 'Pengeluaran melebihi pemasukan. Perlu ditinjau.' : 'Semua cabang pemasukannya melebihi pengeluaran.' }}</small></li>
                </ul>
            </section>
        </div>
    </div>

    <section class="d-panel">
        <div class="d-ph"><h2>Daftar cabang</h2><span>Konsolidasi, transaksi disetujui</span></div>
        <div class="scroll">
            <table class="d-t">
                <thead><tr><th scope="col">Cabang</th><th scope="col" class="r">Pemasukan</th><th scope="col" class="r">Pengeluaran</th><th scope="col" class="r">Saldo</th><th scope="col">Status</th></tr></thead>
                <tbody>
                @foreach ($branches as $i => $b)
                    @php
                        $bNet = $b['income'] - $b['expense'];
                        $none = $b['income'] == 0 && $b['expense'] == 0;
                    @endphp
                    <tr>
                        <td style="white-space:nowrap"><span class="d-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $b['name'] }}</td>
                        <td class="r">{{ $rp($b['income']) }}</td>
                        <td class="r">{{ $rp($b['expense']) }}</td>
                        <td class="r {{ $bNet >= 0 ? 'pos' : 'neg' }}">{{ $rp($bNet) }}</td>
                        <td><span class="d-st {{ $none ? 'none' : ($bNet >= 0 ? 'ok' : 'bad') }}">{{ $none ? 'Belum ada transaksi' : ($bNet >= 0 ? 'Surplus' : 'Defisit') }}</span></td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><th scope="row">Total</th><td class="r">{{ $rp($totInc) }}</td><td class="r">{{ $rp($totExp) }}</td><td class="r {{ ($totInc - $totExp) >= 0 ? 'pos' : 'neg' }}">{{ $rp($totInc - $totExp) }}</td><td></td></tr>
                </tfoot>
            </table>
        </div>
    </section>
@else
    <section class="d-panel"><div class="d-empty">Belum ada data cabang yang bisa ditampilkan.</div></section>
@endif
