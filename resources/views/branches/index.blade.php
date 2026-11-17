@extends('layouts.app')
@section('title', 'Cabang - FinGuard')

@section('content')
    <h1>Cabang</h1>
    <p><a class="btn" href="{{ route('branches.create') }}">Tambah cabang</a></p>
    @error('threshold') <div class="err" role="alert">{{ $message }}</div> @enderror
    @error('delete') <div class="err" role="alert">{{ $message }}</div> @enderror
    @include('deletion_requests._style')

    <div class="card scroll">
        <table>
            <thead><tr><th scope="col">Kode</th><th scope="col">Nama</th><th scope="col">Pengguna</th><th scope="col">Batas approval (Rp)</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            @foreach ($branches as $b)
                <tr>
                    <td>{{ $b->branch_code }}</td>
                    <td>{{ $b->branch_name }}<br><span class="muted">{{ $b->address }}</span></td>
                    <td>{{ $b->users_count }}</td>
                    <td>
                        <form class="row" method="POST" action="{{ route('branches.threshold', $b->branch_id) }}">
                            @csrf
                            <input type="number" name="threshold" min="1" step="1" value="{{ (int) ($b->approvalRule->amount_threshold ?? 0) ?: '' }}" style="width:150px" aria-label="Batas approval {{ $b->branch_name }}" required>
                            <button class="btn btn-sm btn-light" type="submit">Simpan</button>
                        </form>
                    </td>
                    <td><span class="badge b-{{ $b->is_active ? 'active' : 'inactive' }}">{{ $b->is_active ? 'aktif' : 'nonaktif' }}</span></td>
                    <td>
                        <div class="row">
                            <a class="btn btn-sm btn-light" href="{{ route('branches.edit', $b->branch_id) }}" aria-label="Ubah {{ $b->branch_name }}">Ubah</a>
                            <form class="inline" method="POST" action="{{ route('branches.toggle', $b->branch_id) }}">
                                @csrf
                                <button class="btn btn-sm btn-light" type="submit">{{ $b->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            @include('deletion_requests._ajukan', ['type' => 'branch', 'id' => $b->branch_id, 'name' => $b->branch_name, 'pending' => in_array($b->branch_id, $pendingDel), 'blocked' => $b->users_count > 0 ? 'Masih punya pengguna' : (in_array($b->branch_id, $hasTrx) ? 'Sudah punya transaksi' : null)])
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
