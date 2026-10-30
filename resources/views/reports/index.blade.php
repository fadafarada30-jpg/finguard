@extends('layouts.app')
@section('title', 'Laporan - FinGuard')

@section('content')
    <h1>Laporan bulanan</h1>

    <form class="card row" method="GET" action="{{ route('reports.index') }}">
        <label for="month" style="margin:0">Bulan</label>
        <input id="month" type="month" name="month" value="{{ $month }}">
        @if (auth()->user()->hasRole('hq_admin'))
            <label for="branch_id" style="margin:0">Cabang</label>
            <select id="branch_id" name="branch_id" style="width:auto">
                <option value="">Semua cabang (konsolidasi)</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->branch_id }}" @selected($branchId == $b->branch_id)>{{ $b->branch_name }}</option>
                @endforeach
            </select>
        @endif
        <button class="btn btn-sm" type="submit">Tampilkan</button>
    </form>
    @error('month') <div class="err">Format bulan tidak valid.</div> @enderror

    <div class="grid">
        <div class="card stat"><div class="label">Pemasukan</div><div class="value">Rp {{ number_format($income, 0, ',', '.') }}</div></div>
        <div class="card stat"><div class="label">Pengeluaran</div><div class="value">Rp {{ number_format($expense, 0, ',', '.') }}</div></div>
        <div class="card stat"><div class="label">Saldo</div><div class="value">Rp {{ number_format($income - $expense, 0, ',', '.') }}</div></div>
    </div>
    <p class="muted">Hanya transaksi berstatus disetujui (posted) yang dihitung.</p>

    <div class="card scroll">
        <strong>Per kategori</strong>
        <table>
            <thead><tr><th>Kategori</th><th>Tipe</th><th class="num">Jumlah transaksi</th><th class="num">Total</th></tr></thead>
            <tbody>
            @forelse ($byCategory as $row)
                <tr>
                    <td>{{ $row->name }}</td>
                    <td><span class="badge b-{{ $row->type }}">{{ $row->type === 'income' ? 'pemasukan' : 'pengeluaran' }}</span></td>
                    <td class="num">{{ $row->n }}</td>
                    <td class="num">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Tidak ada data pada bulan ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($perBranch->isNotEmpty())
        <div class="card scroll">
            <strong>Konsolidasi per cabang</strong>
            <table>
                <thead><tr><th>Cabang</th><th class="num">Pemasukan</th><th class="num">Pengeluaran</th><th class="num">Saldo</th></tr></thead>
                <tbody>
                @foreach ($perBranch as $row)
                    <tr>
                        <td>{{ $row->branch_name }}</td>
                        <td class="num">Rp {{ number_format($row->income, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format($row->expense, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format($row->income - $row->expense, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
