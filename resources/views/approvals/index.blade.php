@extends('layouts.app')
@section('title', 'Persetujuan - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Menunggu Persetujuan</h1>
            <p class="page-meta">Tinjau transaksi yang melewati batas nominal otorisasi sebelum masuk ke laporan.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-light" href="{{ route('transactions.index') }}">Semua transaksi</a>
        </div>
    </div>

    @if (auth()->user()->hasRole('hq_admin'))
        <div class="info-banner" role="note">
            <b>Batas persetujuan Admin Pusat:</b> hanya transaksi dengan nominal minimal Rp {{ number_format($hqMin, 0, ',', '.') }} yang diputuskan di sini.
        </div>
    @endif

    @error('action')
        <div class="alert-err" role="alert">{{ $message }}</div>
    @enderror

    <div class="card card-flush scroll">
        @if ($items->isEmpty())
            <div class="empty-state">
                <b>Tidak ada transaksi yang menunggu persetujuan</b>
                <p>Semua transaksi yang memerlukan keputusan Anda sudah diproses.</p>
                <a class="btn btn-light" href="{{ route('transactions.index') }}">Lihat daftar transaksi</a>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Cabang</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Dibuat oleh</th>
                        <th scope="col" class="num">Nominal</th>
                        <th scope="col" class="num">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $t)
                        <tr>
                            <td><a href="{{ route('transactions.show', $t->transaction_id) }}">#{{ $t->transaction_id }}</a></td>
                            <td>{{ $t->transaction_date->format('d/m/Y') }}</td>
                            <td>{{ $t->branch->branch_name }}</td>
                            <td><span class="badge b-{{ $t->type }}">{{ $t->category->name }}</span></td>
                            <td>{{ $t->creator->name }}</td>
                            <td class="num">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                            <td class="num">
                                <div class="row" style="justify-content:flex-end">
                                    @can('approve', $t)
                                        <form method="POST" action="{{ route('transactions.approve', $t->transaction_id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm">Setujui</button>
                                        </form>
                                    @endcan
                                    <a href="{{ route('transactions.show', $t->transaction_id) }}" class="btn btn-sm btn-light" aria-label="Lihat detail transaksi #{{ $t->transaction_id }}">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $items])
        @endif
    </div>
@endsection
