@extends('layouts.app')
@section('title', 'Masuk - FinGuard')

@section('content')
    <div class="card" style="max-width:380px; margin:60px auto;">
        <h1>FinGuard</h1>
        <p class="muted">Masuk untuk melanjutkan.</p>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">

            @error('email') <div class="err">{{ $message }}</div> @enderror
            @error('password') <div class="err">{{ $message }}</div> @enderror

            <button class="btn" type="submit" style="width:100%">Masuk</button>
        </form>
    </div>
@endsection
