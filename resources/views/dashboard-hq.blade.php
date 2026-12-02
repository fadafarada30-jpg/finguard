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
        <h1>Ringkasan Konsolidasi</h1>
        <div class="d-meta">{{ $tanggal }} &middot; {{ count($branches) }} cabang &middot; hanya transaksi disetujui</div>
    </div>
    <div class="d-actions">
        <a class="d-btn" href="{{ route('reports.index') }}">Laporan bulanan</a>
        <a class="d-btn" href="{{ route('branch-admins.index') }}">Admin cabang</a>
        <a class="d-btn pri" href="{{ route('branches.create') }}">Tambah cabang</a>
    </div>
</div>

<div class="d-band">
    <section class="d-ledger" aria-label="Posisi kas konsolidasi">
        <div class="d-focal {{ $net >= 0 ? '' : 'bad' }}">
            <div class="l">Saldo konsolidasi</div>
            <div class="v">{{ $rp($net) }}</div>
            <div class="n">
                <span class="d-tag">{{ $net >= 0 ? 'Surplus' : 'Defisit' }}</span>
                <span>Pengeluaran {{ $ratioAll }}% dari pemasukan</span>
            </div>
        </div>
        <div class="d-subgrid">
            <div class="d-cell">
                <div class="l">Total pemasukan</div>
                <div class="v">{{ $rp($inc) }}</div>
                <div class="n">Seluruh cabang disetujui</div>
            </div>
            <div class="d-cell">
                <div class="l">Total pengeluaran</div>
                <div class="v">{{ $rp($exp) }}</div>
                <div class="n">Seluruh cabang disetujui</div>
            </div>
        </div>
    </section>

    <section class="d-queue {{ $pend > 0 ? 'has-items' : '' }}" aria-label="Antrean persetujuan pusat">
        <div class="d-queue-top">
            <div>
                <div class="l">Menunggu persetujuan pusat</div>
                <div class="v">{{ $pend }}</div>
                <div class="n">
                    @if ($pend > 0)
                        Transaksi di atas batas cabang menunggu keputusan Anda.
                    @else
                        Antrean keputusan pusat sedang kosong.
                    @endif
                    @if ($pendBr > 0)
                        {{ $pendBr }} lainnya masih di antrean Admin Cabang.
                    @endif
                </div>
            </div>
            <span class="d-tag {{ $pend > 0 ? 'warn' : 'ok' }}">{{ $pend > 0 ? 'Perlu tindakan' : 'Terkendali' }}</span>
        </div>
        <div class="d-queue-act">
            <a class="d-btn {{ $pend > 0 ? 'pri' : '' }}" href="{{ route('approvals.index') }}">
                {{ $pend > 0 ? 'Tinjau persetujuan' : 'Buka daftar persetujuan' }}
                @if ($pend > 0)<span class="n">{{ $pend }}</span>@endif
            </a>
        </div>
    </section>
</div>

@if (count($branches))
    <div class="d-grid">
        <section class="d-panel">
            <div class="d-ph"><h2>Cabang mana yang surplus dan mana yang tertekan?</h2><span>Pemasukan vs pengeluaran disetujui</span></div>
            <div class="d-pb">@include('dashboard-bars', ['rows' => $rows])</div>
        </section>

        <div class="d-stack">
            <section class="d-panel">
                <div class="d-ph"><h2>Porsi pemasukan per cabang</h2><span>Dari total seluruh cabang</span></div>
                <div class="d-pb">
                    @foreach ($branches as $b)
                        <div class="d-share">
                            <div class="top"><span title="{{ $b['name'] }}">{{ $b['name'] }}</span><span>{{ $jt($b['income']) }} &middot; {{ round($b['income'] / max(1, $totInc) * 100) }}%</span></div>
                            <span class="d-bar"><i style="width:{{ round($b['income'] / $maxInc * 100) }}%"></i></span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="d-panel">
                <div class="d-ph"><h2>Catatan konsolidasi</h2><span>Dihitung langsung dari data cabang</span></div>
                <ul class="d-list">
                    @if ($topBranch)<li><b>Pemasukan terbesar: {{ $topBranch['name'] }}</b><small>{{ round($topBranch['income'] / max(1, $totInc) * 100) }}% dari total pemasukan seluruh cabang.</small></li>@endif
                    <li><b>Rasio pengeluaran: {{ $ratioAll }}%</b><small>Perbandingan total pengeluaran terhadap pemasukan disetujui.</small></li>
                    <li><b>{{ count($deficit) ? 'Cabang defisit: ' . implode(', ', $deficit) : 'Tidak ada cabang defisit' }}</b><small>{{ count($deficit) ? 'Pengeluaran melebihi pemasukan dan perlu ditinjau.' : 'Semua cabang mencatatkan saldo positif atau seimbang.' }}</small></li>
                </ul>
            </section>
        </div>
    </div>

    <section class="d-panel">
        <div class="d-ph"><h2>Rincian per cabang</h2><span>Konsolidasi transaksi disetujui</span></div>
        <div class="scroll">
            @php
                $tableRows = isset($perBranchTable) ? $perBranchTable : null;
                $offset = $tableRows ? max(0, ($tableRows->firstItem() ?? 1) - 1) : 0;
                $displayBranches = $tableRows
                    ? collect($tableRows->items())->map(fn ($r) => ['name' => data_get($r, 'branch_name'), 'income' => (float) data_get($r, 'income'), 'expense' => (float) data_get($r, 'expense')])->all()
                    : $branches;
            @endphp
            <table class="d-t">
                <thead><tr><th scope="col">Cabang</th><th scope="col" class="r">Pemasukan</th><th scope="col" class="r">Pengeluaran</th><th scope="col" class="r">Saldo</th><th scope="col">Status</th></tr></thead>
                <tbody>
                @foreach ($displayBranches as $i => $b)
                    @php
                        $bNet = $b['income'] - $b['expense'];
                        $none = $b['income'] == 0 && $b['expense'] == 0;
                    @endphp
                    <tr>
                        <td style="white-space:nowrap"><span class="d-no">{{ str_pad($offset + $i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $b['name'] }}</td>
                        <td class="r">{{ $rp($b['income']) }}</td>
                        <td class="r">{{ $rp($b['expense']) }}</td>
                        <td class="r {{ $bNet >= 0 ? 'pos' : 'neg' }}">{{ $rp($bNet) }}</td>
                        <td><span class="d-st {{ $none ? 'none' : ($bNet >= 0 ? 'ok' : 'bad') }}">{{ $none ? 'Belum ada transaksi' : ($bNet >= 0 ? 'Surplus' : 'Defisit') }}</span></td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><th scope="row">Total semua cabang</th><td class="r">{{ $rp($totInc) }}</td><td class="r">{{ $rp($totExp) }}</td><td class="r {{ ($totInc - $totExp) >= 0 ? 'pos' : 'neg' }}">{{ $rp($totInc - $totExp) }}</td><td></td></tr>
                </tfoot>
            </table>
        </div>
        @if ($tableRows)
            @include('partials.pagination', ['paginator' => $tableRows])
        @endif
    </section>
@else
    <section class="d-panel">
        <div class="empty-state">
            <b>Belum ada cabang terdaftar</b>
            <p>Tambahkan cabang pertama agar staf dan admin cabang dapat mulai mencatat transaksi.</p>
            <a class="btn" href="{{ route('branches.create') }}">Tambah cabang</a>
        </div>
    </section>
@endif
