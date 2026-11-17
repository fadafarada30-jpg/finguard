@extends('layouts.app')
@section('title', 'Ubah Admin Cabang - FinGuard')

@section('content')
    <h1>Ubah admin cabang</h1>
    <div class="card" style="max-width:520px;">
        <form method="POST" action="{{ route('branch-admins.update', $admin->user_id) }}">
            @csrf
            @method('PUT')
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" maxlength="100" required>
            @error('name') <div class="err">{{ $message }}</div> @enderror

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" maxlength="150" required>
            @error('email') <div class="err">{{ $message }}</div> @enderror

            <p class="muted">Cabang: {{ $admin->branch?->branch_name }}. Cabang dan peran tidak bisa diubah dari sini.</p>

            <div class="row">
                <button class="btn" type="submit">Simpan perubahan</button>
                <a class="btn btn-light" href="{{ route('branch-admins.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
