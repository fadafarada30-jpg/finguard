@extends('layouts.app')
@section('title', 'Tambah Staf - FinGuard')

@section('content')
    <h1>Tambah staf</h1>
    <div class="card" style="max-width:520px;">
        <form method="POST" action="{{ route('staff.store') }}">
            @csrf
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="100" required>
            @error('name') <div class="err">{{ $message }}</div> @enderror

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" required>
            @error('email') <div class="err">{{ $message }}</div> @enderror

            <label for="password">Password awal (min. 10 karakter, huruf besar+kecil, angka)</label>
            <input id="password" type="password" name="password" autocomplete="new-password" required>
            @error('password') <div class="err">{{ $message }}</div> @enderror

            <label for="password_confirmation">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>

            <p class="muted">Akun otomatis berperan Staf di cabang Anda.</p>
            <button class="btn" type="submit">Simpan</button>
        </form>
    </div>
@endsection
