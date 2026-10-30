@extends('layouts.app')
@section('title', 'Audit Log - FinGuard')

@section('content')
    <h1>Audit Log</h1>
    <p class="muted">100 catatan terbaru. Data nominal transaksi tidak ditampilkan di sini.</p>

    <div class="card scroll">
        <strong>Aktivitas</strong>
        <table>
            <thead><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Status</th><th>IP</th><th>Detail</th></tr></thead>
            <tbody>
            @foreach ($logs as $l)
                <tr>
                    <td>{{ $l->created_at->format('d/m H:i:s') }}</td>
                    <td>{{ $l->user_id ?? '-' }}</td>
                    <td>{{ $l->action }}@if ($l->table_name) <span class="muted">({{ $l->table_name }}#{{ $l->record_id }})</span>@endif</td>
                    <td><span class="badge b-{{ $l->status }}">{{ $l->status }}</span></td>
                    <td>{{ $l->ip_address }}</td>
                    <td>{{ $l->details }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="card scroll">
        <strong>Percobaan login</strong>
        <table>
            <thead><tr><th>Waktu</th><th>Email dicoba</th><th>Hasil</th><th>IP</th><th>Alasan</th></tr></thead>
            <tbody>
            @foreach ($attempts as $a)
                <tr>
                    <td>{{ $a->created_at->format('d/m H:i:s') }}</td>
                    <td>{{ $a->email_attempted }}</td>
                    <td><span class="badge b-{{ $a->success ? 'success' : 'failed' }}">{{ $a->success ? 'berhasil' : 'gagal' }}</span></td>
                    <td>{{ $a->ip_address }}</td>
                    <td>{{ $a->failure_reason }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
