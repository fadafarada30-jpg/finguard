@extends('layouts.app')
@section('title', 'Dashboard - FinGuard')

@section('content')
    <h1>Halo, {{ $user->name }}</h1>
    <p class="muted">
        Role: {{ $user->role->role_name }}
        @if ($user->branch) | {{ $user->branch->branch_name }} @else | Semua cabang @endif
    </p>

    @if ($user->hasRole('auditor'))
        <div class="grid">
            <div class="card stat"><div class="label">Login gagal (24 jam)</div><div class="value">{{ $failedLogins }}</div></div>
            <div class="card stat"><div class="label">Akses ditolak (24 jam)</div><div class="value">{{ $deniedAccess }}</div></div>
            <div class="card stat"><div class="label">Akun terkunci saat ini</div><div class="value">{{ $lockedAccounts }}</div></div>
        </div>
        <p class="muted">Sebagai auditor, Anda tidak memiliki akses ke data transaksi.</p>
    @else
        <div class="grid">
            <div class="card stat"><div class="label">Pemasukan (disetujui)</div><div class="value">Rp {{ number_format($income, 0, ',', '.') }}</div></div>
            <div class="card stat"><div class="label">Pengeluaran (disetujui)</div><div class="value">Rp {{ number_format($expense, 0, ',', '.') }}</div></div>
            <div class="card stat"><div class="label">Saldo</div><div class="value">Rp {{ number_format($income - $expense, 0, ',', '.') }}</div></div>
            <div class="card stat"><div class="label">Menunggu persetujuan</div><div class="value">{{ $pending }}</div>
                @if ($user->hasRole('branch_admin', 'hq_admin'))<a href="{{ route('approvals.index') }}">Lihat daftar</a>@endif
            </div>
        </div>

        @if ($user->hasRole('hq_admin'))
            <div class="card scroll">
                <strong>Laporan konsolidasi per cabang</strong>
                <table>
                    <thead><tr><th>Cabang</th><th class="num">Pemasukan</th><th class="num">Pengeluaran</th><th class="num">Saldo</th></tr></thead>
                    <tbody>
                    @foreach ($perBranch as $row)
                        <tr>
                            <td>{{ $row->branch_name }}</td>
                            <td class="num">Rp {{ number_format($row->income, 0, ',', '.') }}</td>
                            <td class="num">Rp {{ number_format($row->expense, 0, ',', '.') }}</td>
                            <td class="num">Rp {{ number_format($row->income - $row->expense, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif
@endsection
