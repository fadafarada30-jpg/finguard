@extends('layouts.app')
@section('title', 'Staf - FinGuard')

@section('content')
@php
    $list = $staff ?? $staffs ?? $staffList ?? $users ?? $items ?? $rows ?? collect();
@endphp

    <div class="page-head">
        <div>
            <h1>Staf Cabang</h1>
            <p class="page-meta">Kelola akun staf yang berwenang menginput transaksi di cabang Anda.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('staff.create') }}">Tambah staf</a>
        </div>
    </div>

    <div class="card card-flush scroll">
        @if ($list->isEmpty())
            <div class="empty-state">
                <b>Belum ada staf di cabang ini</b>
                <p>Tambahkan akun staf agar pencatatan transaksi cabang dapat dimulai.</p>
                <a class="btn" href="{{ route('staff.create') }}">Tambah staf</a>
            </div>
        @else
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
                    @foreach ($list as $s)
                        <tr>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->email }}</td>
                            <td><span class="badge b-{{ $s->status }}">{{ $s->status === 'active' ? 'Aktif' : $s->status }}</span></td>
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
                    @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $list])
        @endif
    </div>
@endsection
