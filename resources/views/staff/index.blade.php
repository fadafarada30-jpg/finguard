@extends('layouts.app')
@section('title', 'Staf - FinGuard')

@section('content')
    <h1>Staf cabang</h1>
    <p><a class="btn" href="{{ route('staff.create') }}">Tambah staf</a></p>

    <div class="card scroll">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Login terakhir</th><th></th></tr></thead>
            <tbody>
            @forelse ($staff as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->email }}</td>
                    <td><span class="badge b-{{ $s->status }}">{{ $s->status }}</span></td>
                    <td>{{ $s->last_login_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('staff.toggle', $s->user_id) }}">
                            @csrf
                            <button class="btn btn-sm btn-light" type="submit">{{ $s->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada staf.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
