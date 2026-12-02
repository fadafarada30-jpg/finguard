@extends('layouts.app')
@section('title', 'Tambah Staf - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Staf</h1>
            <p class="page-meta">Akun otomatis berperan sebagai Staf di cabang Anda.</p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('staff.store') }}">
            @csrf

            <label for="name">Nama lengkap <span class="req">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="100" placeholder="Nama lengkap staf" required>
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
                <button class="btn" type="submit">Simpan staf</button>
                <a class="btn btn-light" href="{{ route('staff.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
