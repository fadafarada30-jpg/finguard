@extends('layouts.app')
@section('title', 'Transaksi #' . $transaction->transaction_id . ' - FinGuard')

@section('content')
    <h1>Transaksi #{{ $transaction->transaction_id }}</h1>
    <div class="card">
        <table>
            <tr><th>Cabang</th><td>{{ $transaction->branch->branch_name }}</td></tr>
            <tr><th>Tanggal</th><td>{{ $transaction->transaction_date->format('d/m/Y') }}</td></tr>
            <tr><th>Kategori</th><td>{{ $transaction->category->name }} ({{ $transaction->type }})</td></tr>
            <tr><th>Nominal</th><td>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td></tr>
            <tr><th>Deskripsi</th><td>{{ $transaction->description ?: '-' }}</td></tr>
            <tr><th>Dibuat oleh</th><td>{{ $transaction->creator->name }}</td></tr>
            <tr><th>Status</th><td><span class="badge b-{{ $transaction->status }}">{{ $transaction->status }}</span></td></tr>
            @if ($transaction->status === 'voided')
                <tr><th>Alasan void</th><td>{{ $transaction->void_reason }}</td></tr>
            @endif
        </table>

        @error('action') <div class="err">{{ $message }}</div> @enderror

        @if ($transaction->status === 'pending_approval')
            @can('approve', $transaction)
                <form class="inline" method="POST" action="{{ route('transactions.approve', $transaction->transaction_id) }}">
                    @csrf
                    <button class="btn" type="submit">Setujui</button>
                </form>
            @endcan
        @endif

        @if ($transaction->status !== 'voided')
            @can('void', $transaction)
                <form method="POST" action="{{ route('transactions.void', $transaction->transaction_id) }}" style="margin-top:16px;">
                    @csrf
                    <label for="void_reason">Alasan void (wajib)</label>
                    <input id="void_reason" type="text" name="void_reason" maxlength="255" value="{{ old('void_reason') }}" required>
                    @error('void_reason') <div class="err">{{ $message }}</div> @enderror
                    <button class="btn btn-danger" type="submit">Void transaksi</button>
                </form>
            @endcan
        @endif

        <p><a class="btn btn-light" href="{{ route('transactions.index') }}">Kembali</a></p>
    </div>
@endsection
