@extends('layouts.app')
@section('title', 'Audit Log - FinGuard')

@section('content')
    <style>
        .aud-kode { display: block; font-size: 12px; color: var(--muted, #5b6b66); font-family: ui-monospace, Consolas, monospace; }
        .aud-peran { display: block; font-size: 12.5px; color: var(--muted, #5b6b66); }
        .aud-obj { display: block; font-size: 13px; color: var(--muted, #5b6b66); }
        tr.aud-bad td { background: #FBF3E4; }
        tr.aud-denied td { background: #FBECEA; }
    </style>

    <h1>Audit Log</h1>
    <p class="muted">100 catatan terbaru, yang terbaru di atas. Data nominal transaksi tidak ditampilkan di sini. Baris berlatar kuning adalah aksi yang gagal, dan merah adalah aksi yang diblokir sistem.</p>

    <div class="card scroll">
        <strong>Aktivitas</strong>
        <table>
            <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aktivitas</th><th>Hasil</th><th>IP</th><th>Keterangan</th></tr></thead>
            <tbody>
            @foreach ($rows as $r)
                <tr class="{{ $r['status'] === 'denied' ? 'aud-denied' : ($r['status'] === 'failed' ? 'aud-bad' : '') }}">
                    <td>{{ $r['waktu'] }}</td>
                    <td>
                        @if ($r['nama'])
                            {{ $r['nama'] }} @if ($r['dihapus']) <span class="muted">(akun dihapus)</span>@endif
                            <span class="aud-peran">{{ $r['peran'] }}</span>
                        @else
                            <span class="muted">Tidak dikenal</span>
                        @endif
                    </td>
                    <td>
                        {{ $r['aksi'] }}
                        @if ($r['objek'])
                            <span class="aud-obj">{{ $r['objek'] }}</span>
                        @endif
                        <span class="aud-kode">{{ $r['kode'] }}</span>
                    </td>
                    <td><span class="badge b-{{ $r['status'] }}">{{ $r['statusText'] }}</span></td>
                    <td>{{ $r['ip'] }}</td>
                    <td>{{ $r['detail'] }}</td>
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
                    <td>{{ $a->created_at->format('d/m/Y H:i:s') }}</td>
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
