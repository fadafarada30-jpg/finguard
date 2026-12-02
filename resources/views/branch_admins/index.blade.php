@extends('layouts.app')
@section('title', 'Admin Cabang - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Admin Cabang</h1>
            <p class="page-meta">Kelola akun admin penanggung jawab di tiap cabang.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="{{ route('branch-admins.create') }}">Tambah admin cabang</a>
        </div>
    </div>

    @error('delete') <div class="alert-err" role="alert">{{ $message }}</div> @enderror
    @include('deletion_requests._style')

    <div class="card card-flush scroll">
        @if ($admins->isEmpty())
            <div class="empty-state">
                <b>Belum ada akun Admin Cabang</b>
                <p>Buat akun Admin Cabang agar tiap cabang dapat meninjau transaksi dan mengelola stafnya.</p>
                <a class="btn" href="{{ route('branch-admins.create') }}">Tambah admin cabang</a>
            </div>
        @else
            <table>
                <thead><tr><th scope="col">Nama</th><th scope="col">Email</th><th scope="col">Cabang</th><th scope="col">Status</th><th scope="col">Login terakhir</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                @foreach ($admins as $a)
                    <tr>
                        <td>{{ $a->name }}</td>
                        <td>{{ $a->email }}</td>
                        <td>{{ $a->branch?->branch_name }}</td>
                        <td><span class="badge b-{{ $a->status }}">{{ $a->status === 'active' ? 'Aktif' : $a->status }}</span></td>
                        <td>{{ $a->last_login_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            <div class="row">
                                <a class="btn btn-sm btn-light" href="{{ route('branch-admins.edit', $a->user_id) }}" aria-label="Ubah {{ $a->name }}">Ubah</a>
                                <form class="inline" method="POST" action="{{ route('branch-admins.toggle', $a->user_id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-light" type="submit">{{ $a->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form class="inline" method="POST" action="{{ route('accounts.reset-password', $a->user_id) }}" data-name="{{ $a->name }}" onsubmit="return confirm('Buat sandi sementara untuk ' + this.dataset.name + '? Sandi lama langsung tidak berlaku dan sesi aktifnya diputus.');">
                                    @csrf
                                    <button class="btn btn-sm btn-light" type="submit">Reset sandi</button>
                                </form>
                                @include('deletion_requests._ajukan', ['type' => 'branch_admin', 'id' => $a->user_id, 'name' => $a->name, 'pending' => in_array($a->user_id, $pendingDel), 'blocked' => in_array($a->user_id, $hasTrx) ? 'Tercatat pada transaksi' : null])
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $admins])
        @endif
    </div>
@endsection
