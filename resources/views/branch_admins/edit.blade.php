@extends('layouts.app')
@section('title', 'Ubah Admin Cabang - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ubah Admin Cabang</h1>
            <p class="page-meta">Cabang: {{ $admin->branch?->branch_name }}. Cabang dan peran tidak dapat diubah dari formulir ini.</p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('branch-admins.update', $admin->user_id) }}">
            @csrf
            @method('PUT')

            <label for="name">Nama lengkap <span class="req">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" maxlength="100" required>
            @error('name') <div class="err" role="alert">{{ $message }}</div> @enderror

            <label for="email">Email <span class="req">*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" maxlength="150" required>
            @error('email') <div class="err" role="alert">{{ $message }}</div> @enderror

            <div class="form-actions">
                <button class="btn" type="submit">Simpan perubahan</button>
                <a class="btn btn-light" href="{{ route('branch-admins.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
