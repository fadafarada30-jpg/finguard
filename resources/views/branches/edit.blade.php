@extends('layouts.app')
@section('title', 'Ubah Cabang - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Cabang</h1>
            <p class="page-meta">Perbarui informasi cabang. Batas nominal approval diubah langsung dari daftar cabang.</p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('branches.update', $branch->branch_id) }}">
            @csrf
            @method('PUT')

            <label for="branch_code">Kode cabang <span class="req">*</span></label>
            <input id="branch_code" type="text" name="branch_code" value="{{ old('branch_code', $branch->branch_code) }}" maxlength="20" required>
            <p class="field-hint">Gunakan huruf besar atau angka tanpa spasi, misal MLG.</p>
            @error('branch_code') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="branch_name">Nama cabang <span class="req">*</span></label>
            <input id="branch_name" type="text" name="branch_name" value="{{ old('branch_name', $branch->branch_name) }}" maxlength="100" required>
            @error('branch_name') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="address">Alamat (opsional)</label>
            <input id="address" type="text" name="address" value="{{ old('address', $branch->address) }}" maxlength="255">
            @error('address') <div class="err" role="alert">{{ $message }}</div> @enderror

            <div class="form-actions">
                <button class="btn" type="submit">Simpan perubahan</button>
                <a class="btn btn-light" href="{{ route('branches.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
