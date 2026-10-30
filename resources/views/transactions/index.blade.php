@extends('layouts.app')
@section('title', 'Transaksi - FinGuard')

@section('content')
    <h1>Transaksi</h1>
    <div class="card scroll">
        <table>
            <thead>
            <tr>
                <th>ID</th><th>Tanggal</th>
                @if (auth()->user()->hasRole('hq_admin'))<th>Cabang</th>@endif
                <th>Kategori</th><th>Dibuat oleh</th><th class="num">Nominal</th><th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td><a href="{{ route('transactions.show', $t->transaction_id) }}">#{{ $t->transaction_id }}</a></td>
                    <td>{{ $t->transaction_date->format('d/m/Y') }}</td>
                    @if (auth()->user()->hasRole('hq_admin'))<td>{{ $t->branch->branch_name }}</td>@endif
                    <td><span class="badge b-{{ $t->type }}">{{ $t->category->name }}</span></td>
                    <td>{{ $t->creator->name }}</td>
                    <td class="num">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td><span class="badge b-{{ $t->status }}">{{ $t->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
