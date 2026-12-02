@extends('layouts.app')
@section('title', 'Persetujuan - FinGuard')

@section('content')
    <h1>Menunggu persetujuan</h1>
    @if (auth()->user()->hasRole('hq_admin'))
        <p class="muted">Admin pusat hanya menyetujui transaksi dengan nominal minimal Rp {{ number_format($hqMin, 0, ',', '.') }}.</p>
    @endif
    @error('action') <div class="err">{{ $message }}</div> @enderror

    <div class="card scroll">
        <table>
            <thead>
            <tr><th scope="col">ID</th><th scope="col">Tanggal</th><th scope="col">Cabang</th><th scope="col">Kategori</th><th scope="col">Dibuat oleh</th><th scope="col" class="num">Nominal</th><th scope="col">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($items as $t)
                <tr>
                    <td><a href="{{ route('transactions.show', $t->transaction_id) }}">#{{ $t->transaction_id }}</a></td>
                    <td>{{ $t->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $t->branch->branch_name }}</td>
                    <td><span class="badge b-{{ $t->type }}">{{ $t->category->name }}</span></td>
                    <td>{{ $t->creator->name }}</td>
                    <td class="num">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td>
                        <div class="row">
                            <a class="btn btn-sm btn-light" href="{{ route('transactions.show', $t->transaction_id) }}">Detail</a>
                            @can('approve', $t)
                                <form class="inline" method="POST" action="{{ route('transactions.approve', $t->transaction_id) }}">
                                    @csrf
                                    <button class="btn btn-sm" type="submit">Setujui</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Tidak ada transaksi yang menunggu persetujuan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
