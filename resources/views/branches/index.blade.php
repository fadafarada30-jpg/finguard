@extends('layouts.app')
@section('title', 'Cabang - FinGuard')

@section('content')
    <h1>Cabang</h1>
    <p><a class="btn" href="{{ route('branches.create') }}">Tambah cabang</a></p>
    @error('threshold') <div class="err">{{ $message }}</div> @enderror

    <div class="card scroll">
        <table>
            <thead><tr><th>Kode</th><th>Nama</th><th>Pengguna</th><th>Batas approval (Rp)</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($branches as $b)
                <tr>
                    <td>{{ $b->branch_code }}</td>
                    <td>{{ $b->branch_name }}<br><span class="muted">{{ $b->address }}</span></td>
                    <td>{{ $b->users_count }}</td>
                    <td>
                        <form class="row" method="POST" action="{{ route('branches.threshold', $b->branch_id) }}">
                            @csrf
                            <input type="number" name="threshold" min="1" step="1" value="{{ (int) ($b->approvalRule->amount_threshold ?? 0) ?: '' }}" style="width:150px" required>
                            <button class="btn btn-sm btn-light" type="submit">Simpan</button>
                        </form>
                    </td>
                    <td><span class="badge b-{{ $b->is_active ? 'active' : 'inactive' }}">{{ $b->is_active ? 'aktif' : 'nonaktif' }}</span></td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('branches.toggle', $b->branch_id) }}">
                            @csrf
                            <button class="btn btn-sm btn-light" type="submit">{{ $b->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
