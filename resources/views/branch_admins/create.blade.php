@extends('layouts.app')
@section('title', 'Tambah Admin Cabang - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Admin Cabang</h1>
            <p class="page-meta">Akun yang dibuat otomatis berperan sebagai Admin Cabang pada cabang yang dipilih.</p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('branch-admins.store') }}">
            @csrf

            <label for="branch_id">Cabang <span class="req">*</span></label>
            <select id="branch_id" name="branch_id" required>
                <option value="">Pilih cabang</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->branch_id }}" @selected(old('branch_id') == $b->branch_id)>{{ $b->branch_name }}</option>
                @endforeach
            </select>
            @error('branch_id') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="name">Nama lengkap <span class="req">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="100" placeholder="Nama lengkap admin" required>
            @error('name') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="email">Email <span class="req">*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" placeholder="email@perusahaan.com" required>
            @error('email') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="password">Kata sandi awal <span class="req">*</span></label>
            <input id="password" type="password" name="password" autocomplete="new-password" required>
            <p class="field-hint">Minimal 10 karakter, memuat huruf besar, huruf kecil, dan angka.</p>
            @error('password') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="password_confirmation">Ulangi kata sandi <span class="req">*</span></label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>

            <div class="form-actions">
                <button class="btn" type="submit">Simpan admin cabang</button>
                <a class="btn btn-light" href="{{ route('branch-admins.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
