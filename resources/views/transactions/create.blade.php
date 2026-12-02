@extends('layouts.app')
@section('title', 'Input Transaksi - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Input Transaksi</h1>
            <p class="page-meta">Catat transaksi pemasukan atau pengeluaran baru untuk cabang Anda. Transaksi yang tersimpan tidak dapat diedit.</p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('transactions.store') }}">
            @csrf

            <label for="category_id">Kategori <span class="req">*</span></label>
            <select id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->category_id }}" @selected(old('category_id') == $c->category_id)>
                        {{ $c->name }} ({{ $c->type === 'income' ? 'pemasukan' : 'pengeluaran' }})
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="amount">Nominal (Rp) <span class="req">*</span></label>
            <input id="amount" type="number" name="amount" min="1" step="1" value="{{ old('amount') }}" placeholder="Contoh: 1500000" required>
            @error('amount') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="transaction_date">Tanggal <span class="req">*</span></label>
            <input id="transaction_date" type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
            @error('transaction_date') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="description">Deskripsi (opsional)</label>
            <input id="description" type="text" name="description" maxlength="255" value="{{ old('description') }}" placeholder="Keterangan singkat transaksi">
            @error('description') <div class="err" role="alert">{{ $message }}</div> @enderror

            <div class="form-actions">
                <button class="btn" type="submit">Simpan transaksi</button>
                <a class="btn btn-light" href="{{ route('transactions.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
