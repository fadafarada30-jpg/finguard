@extends('layouts.app')
@section('title', 'Admin Cabang - FinGuard')

@section('content')
    <h1>Admin cabang</h1>
    <p><a class="btn" href="{{ route('branch-admins.create') }}">Tambah admin cabang</a></p>

    <div class="card scroll">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Cabang</th><th>Status</th><th>Login terakhir</th><th></th></tr></thead>
            <tbody>
            @forelse ($admins as $a)
                <tr>
                    <td>{{ $a->name }}</td>
                    <td>{{ $a->email }}</td>
                    <td>{{ $a->branch?->branch_name }}</td>
                    <td><span class="badge b-{{ $a->status }}">{{ $a->status }}</span></td>
                    <td>{{ $a->last_login_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('branch-admins.toggle', $a->user_id) }}">
                            @csrf
                            <button class="btn btn-sm btn-light" type="submit">{{ $a->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada admin cabang.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
