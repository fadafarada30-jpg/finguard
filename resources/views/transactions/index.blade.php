@extends('layouts.app')
@section('title', 'Transaksi - FinGuard')

@section('content')
    @php
        $statusLabel = ['pending_approval' => 'Menunggu persetujuan', 'posted' => 'Tercatat', 'voided' => 'Dibatalkan'];
    @endphp
    <h1>Transaksi</h1>
    <div class="card scroll">
        <table>
            <thead>
            <tr>
                <th scope="col">ID</th><th scope="col">Tanggal</th>
                @if (auth()->user()->hasRole('hq_admin'))<th scope="col">Cabang</th>@endif
                <th scope="col">Kategori</th><th scope="col">Dibuat oleh</th><th scope="col" class="num">Nominal</th><th scope="col">Status</th><th scope="col">Aksi</th>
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
                    <td><span class="badge b-{{ $t->status }}">{{ $statusLabel[$t->status] ?? $t->status }}</span></td>
                    <td><a class="btn btn-sm btn-light" href="{{ route('transactions.show', $t->transaction_id) }}" aria-label="Lihat detail transaksi #{{ $t->transaction_id }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
