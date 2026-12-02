@extends('layouts.app')
@section('title', 'Tambah Cabang - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Cabang</h1>
            <p class="page-meta">Daftarkan cabang baru beserta batas nominal transaksi yang memerlukan persetujuan.</p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('branches.store') }}">
            @csrf

            <label for="branch_code">Kode cabang <span class="req">*</span></label>
            <input id="branch_code" type="text" name="branch_code" value="{{ old('branch_code') }}" maxlength="20" placeholder="Misal: MLG" required>
            <p class="field-hint">Gunakan huruf besar atau angka tanpa spasi.</p>
            @error('branch_code') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="branch_name">Nama cabang <span class="req">*</span></label>
            <input id="branch_name" type="text" name="branch_name" value="{{ old('branch_name') }}" maxlength="100" placeholder="Misal: Cabang Malang" required>
            @error('branch_name') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="address">Alamat (opsional)</label>
            <input id="address" type="text" name="address" value="{{ old('address') }}" maxlength="255" placeholder="Alamat lengkap cabang">
            @error('address') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="threshold">Batas nominal approval (Rp) <span class="req">*</span></label>
            <input id="threshold" type="number" name="threshold" min="1" step="1" value="{{ old('threshold', 5000000) }}" required>
            <p class="field-hint">Transaksi di atas nominal ini memerlukan persetujuan sebelum tercatat.</p>
            @error('threshold') <div class="err" role="alert">{{ $message }}</div> @enderror

            <div class="form-actions">
                <button class="btn" type="submit">Simpan cabang</button>
                <a class="btn btn-light" href="{{ route('branches.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
