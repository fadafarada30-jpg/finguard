@extends('layouts.app')
@section('title', 'Laporan - FinGuard')

@section('content')
    @php
        $net = $income - $expense;
    @endphp
    <div class="page-head">
        <div>
            <h1>Laporan Bulanan</h1>
            <p class="page-meta">Hanya transaksi berstatus disetujui (posted) yang dihitung pada periode terpilih.</p>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('reports.index') }}" class="row" style="align-items:flex-end;gap:12px;">
            <div>
                <label for="month">Bulan</label>
                <input id="month" type="month" name="month" value="{{ $month }}" style="min-width:170px;">
            </div>

            @if (auth()->user()->hasRole('hq_admin'))
                <div>
                    <label for="branch_id">Cabang</label>
                    <select id="branch_id" name="branch_id" style="min-width:220px;">
                        <option value="">Semua cabang (konsolidasi)</option>
                        @foreach ($branches as $b)
                            <option value="{{ $b->branch_id }}" @selected($branchId == $b->branch_id)>{{ $b->branch_name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <button type="submit" class="btn">Tampilkan</button>
            </div>
        </form>
        @error('month')
            <div class="err" role="alert">Format bulan tidak valid.</div>
        @enderror
    </div>

    <div class="grid">
        <div class="card stat">
            <div class="label">Pemasukan disetujui</div>
            <div class="value pos">Rp {{ number_format($income, 0, ',', '.') }}</div>
        </div>
        <div class="card stat">
            <div class="label">Pengeluaran disetujui</div>
            <div class="value neg">Rp {{ number_format($expense, 0, ',', '.') }}</div>
        </div>
        <div class="card stat">
            <div class="label">Saldo periode</div>
            <div class="value {{ $net >= 0 ? 'pos' : 'neg' }}">Rp {{ number_format($net, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="card card-flush scroll">
        <div class="card-head">
            <h2>Rekap per Kategori</h2>
            <span>Periode {{ $month }}</span>
        </div>
        @if ($byCategory->isEmpty())
            <div class="empty-state">
                <b>Belum ada transaksi disetujui pada {{ $month }}</b>
                <p>Pilih bulan atau cabang lain untuk melihat rekap kategori.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th scope="col">Kategori</th>
                        <th scope="col">Tipe</th>
                        <th scope="col" class="num">Jumlah transaksi</th>
                        <th scope="col" class="num">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($byCategory as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td>
                                <span class="badge b-{{ $row->type }}">
                                    {{ $row->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td class="num">{{ $row->n }}</td>
                            <td class="num">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $byCategory, 'perPageParam' => 'cat_per_page'])
        @endif
    </div>

    @if ($perBranch->total() > 0)
        <div class="card card-flush scroll">
            <div class="card-head">
                <h2>Konsolidasi per Cabang</h2>
                <span>Perbandingan pemasukan, pengeluaran, dan saldo</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Cabang</th>
                        <th scope="col" class="num">Pemasukan</th>
                        <th scope="col" class="num">Pengeluaran</th>
                        <th scope="col" class="num">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perBranch as $row)
                        @php $rowNet = $row->income - $row->expense; @endphp
                        <tr>
                            <td>{{ $row->branch_name }}</td>
                            <td class="num pos">Rp {{ number_format($row->income, 0, ',', '.') }}</td>
                            <td class="num neg">Rp {{ number_format($row->expense, 0, ',', '.') }}</td>
                            <td class="num {{ $rowNet >= 0 ? 'pos' : 'neg' }}">Rp {{ number_format($rowNet, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $perBranch, 'perPageParam' => 'branch_per_page'])
        </div>
    @endif
@endsection
