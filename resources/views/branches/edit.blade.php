@extends('layouts.app')
@section('title', 'Ubah Cabang - FinGuard')

@section('content')
    <h1>Ubah cabang</h1>
    <div class="card" style="max-width:520px;">
        <form method="POST" action="{{ route('branches.update', $branch->branch_id) }}">
            @csrf
            @method('PUT')
            <label for="branch_code">Kode cabang (huruf besar/angka, mis. MLG)</label>
            <input id="branch_code" type="text" name="branch_code" value="{{ old('branch_code', $branch->branch_code) }}" maxlength="20" required>
            @error('branch_code') <div class="err">{{ $message }}</div> @enderror

            <label for="branch_name">Nama cabang</label>
            <input id="branch_name" type="text" name="branch_name" value="{{ old('branch_name', $branch->branch_name) }}" maxlength="100" required>
            @error('branch_name') <div class="err">{{ $message }}</div> @enderror

            <label for="address">Alamat (opsional)</label>
            <input id="address" type="text" name="address" value="{{ old('address', $branch->address) }}" maxlength="255">
            @error('address') <div class="err">{{ $message }}</div> @enderror

            <p class="muted">Batas approval diubah dari daftar cabang.</p>

            <div class="row">
                <button class="btn" type="submit">Simpan perubahan</button>
                <a class="btn btn-light" href="{{ route('branches.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
