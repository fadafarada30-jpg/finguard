@extends('layouts.app')
@section('title', 'Transaksi - FinGuard')

@section('content')
    @php
        $statusLabel = ['pending_approval' => 'Menunggu persetujuan', 'posted' => 'Tercatat', 'voided' => 'Dibatalkan'];
    @endphp
    <div class="page-head">
        <div>
            <h1>Transaksi</h1>
            <p class="page-meta">Riwayat transaksi sesuai ruang lingkup cabang dan peran Anda.</p>
        </div>
        @if (auth()->user()->hasRole('staff'))
            <div class="page-actions">
                <a class="btn" href="{{ route('transactions.create') }}">Input transaksi</a>
            </div>
        @endif
    </div>

    <div class="card card-flush scroll">
        @if ($transactions->isEmpty())
            <div class="empty-state">
                <b>Belum ada transaksi tercatat</b>
                <p>{{ auth()->user()->hasRole('staff') ? 'Mulai catat transaksi pemasukan atau pengeluaran cabang Anda.' : 'Transaksi yang diinput staf akan muncul di daftar ini.' }}</p>
                @if (auth()->user()->hasRole('staff'))
                    <a class="btn" href="{{ route('transactions.create') }}">Input transaksi pertama</a>
                @endif
            </div>
        @else
            <table>
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Tanggal</th>
                    @if (auth()->user()->hasRole('hq_admin'))<th scope="col">Cabang</th>@endif
                    <th scope="col">Kategori</th>
                    <th scope="col">Dibuat oleh</th>
                    <th scope="col" class="num">Nominal</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="num">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($transactions as $t)
                    <tr>
                        <td><a href="{{ route('transactions.show', $t->transaction_id) }}">#{{ $t->transaction_id }}</a></td>
                        <td>{{ $t->transaction_date->format('d/m/Y') }}</td>
                        @if (auth()->user()->hasRole('hq_admin'))<td>{{ $t->branch->branch_name }}</td>@endif
                        <td><span class="badge b-{{ $t->type }}">{{ $t->category->name }}</span></td>
                        <td>{{ $t->creator->name }}</td>
                        <td class="num">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                        <td><span class="badge b-{{ $t->status }}">{{ $statusLabel[$t->status] ?? $t->status }}</span></td>
                        <td class="num"><a class="btn btn-sm btn-light" href="{{ route('transactions.show', $t->transaction_id) }}" aria-label="Lihat detail transaksi #{{ $t->transaction_id }}">Detail</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $transactions])
        @endif
    </div>
@endsection
