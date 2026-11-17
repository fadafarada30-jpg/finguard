@extends('layouts.app')
@section('title', 'Staf - FinGuard')

@section('content')
@php
$list = $staff ?? $staffs ?? $staffList ?? $users ?? $items ?? $rows ?? collect();
@endphp

<h1>Staf cabang</h1>
<p><a class="btn" href="{{ route('staff.create') }}">Tambah staf</a></p>

<div class="card scroll">
    <table>
        <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col">Email</th>
                <th scope="col">Status</th>
                <th scope="col">Login terakhir</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($list as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td><span class="badge b-{{ $s->status }}">{{ $s->status }}</span></td>
                <td>{{ $s->last_login_at ? \Illuminate\Support\Carbon::parse($s->last_login_at)->format('d/m/Y H:i') : '-' }}</td>
                <td>
                    <div class="row">
                        <form class="inline" method="POST" action="{{ route('staff.toggle', $s->user_id) }}">
                            @csrf
                            <button class="btn btn-sm btn-light" type="submit">{{ $s->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form class="inline" method="POST" action="{{ route('accounts.reset-password', $s->user_id) }}" data-name="{{ $s->name }}" onsubmit="return confirm('Buat sandi sementara untuk ' + this.dataset.name + '? Sandi lama langsung tidak berlaku dan sesi aktifnya diputus.');">
                            @csrf
                            <button class="btn btn-sm btn-light" type="submit">Reset sandi</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="muted">Belum ada staf.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (is_object($list) && method_exists($list, 'links'))
{{ $list->links() }}
@endif
@endsection