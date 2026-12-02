@extends('layouts.app')
@section('title', 'Tambah Cabang - FinGuard')

@section('content')
    <h1>Tambah cabang</h1>
    <div class="card" style="max-width:520px;">
        <form method="POST" action="{{ route('branches.store') }}">
            @csrf
            <label for="branch_code">Kode cabang (huruf besar/angka, mis. MLG)</label>
            <input id="branch_code" type="text" name="branch_code" value="{{ old('branch_code') }}" maxlength="20" required>
            @error('branch_code') <div class="err">{{ $message }}</div> @enderror

            <label for="branch_name">Nama cabang</label>
            <input id="branch_name" type="text" name="branch_name" value="{{ old('branch_name') }}" maxlength="100" required>
            @error('branch_name') <div class="err">{{ $message }}</div> @enderror

            <label for="address">Alamat (opsional)</label>
            <input id="address" type="text" name="address" value="{{ old('address') }}" maxlength="255">
            @error('address') <div class="err">{{ $message }}</div> @enderror

            <label for="threshold">Batas nominal approval (Rp)</label>
            <input id="threshold" type="number" name="threshold" min="1" step="1" value="{{ old('threshold', 5000000) }}" required>
            @error('threshold') <div class="err">{{ $message }}</div> @enderror

            <button class="btn" type="submit">Simpan</button>
        </form>
    </div>
@endsection
