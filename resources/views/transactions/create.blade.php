@extends('layouts.app')
@section('title', 'Input Transaksi - FinGuard')

@section('content')
    <h1>Input Transaksi</h1>
    <div class="card" style="max-width:520px;">
        <form method="POST" action="{{ route('transactions.store') }}">
            @csrf
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- pilih --</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->category_id }}" @selected(old('category_id') == $c->category_id)>
                        {{ $c->name }} ({{ $c->type === 'income' ? 'pemasukan' : 'pengeluaran' }})
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="err">{{ $message }}</div> @enderror

            <label for="amount">Nominal (Rp)</label>
            <input id="amount" type="number" name="amount" min="1" step="1" value="{{ old('amount') }}" required>
            @error('amount') <div class="err">{{ $message }}</div> @enderror

            <label for="transaction_date">Tanggal</label>
            <input id="transaction_date" type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
            @error('transaction_date') <div class="err">{{ $message }}</div> @enderror

            <label for="description">Deskripsi (opsional)</label>
            <input id="description" type="text" name="description" maxlength="255" value="{{ old('description') }}">
            @error('description') <div class="err">{{ $message }}</div> @enderror

            <button class="btn" type="submit">Simpan</button>
        </form>
    </div>
@endsection
