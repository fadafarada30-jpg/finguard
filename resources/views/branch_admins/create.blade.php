@extends('layouts.app')
@section('title', 'Tambah Admin Cabang - FinGuard')

@section('content')
    <h1>Tambah admin cabang</h1>
    <div class="card" style="max-width:520px;">
        <form method="POST" action="{{ route('branch-admins.store') }}">
            @csrf
            <label for="branch_id">Cabang</label>
            <select id="branch_id" name="branch_id" required>
                <option value="">-- pilih --</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->branch_id }}" @selected(old('branch_id') == $b->branch_id)>{{ $b->branch_name }}</option>
                @endforeach
            </select>
            @error('branch_id') <div class="err">{{ $message }}</div> @enderror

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

            <p class="muted">Akun otomatis berperan Admin Cabang.</p>
            <button class="btn" type="submit">Simpan</button>
        </form>
    </div>
@endsection
