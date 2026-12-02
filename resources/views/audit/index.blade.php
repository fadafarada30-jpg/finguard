@extends('layouts.app')
@section('title', 'Audit Log - FinGuard')

@section('content')
    <style>
        .aud-kode { display: block; font-size: 12px; color: var(--ink-3); font-family: ui-monospace, Consolas, monospace; }
        .aud-peran { display: block; font-size: 12.5px; color: var(--ink-2); }
        .aud-obj { display: block; font-size: 13px; color: var(--ink-2); }
        tr.aud-bad td { background: #FBF3E4; }
        tr.aud-denied td { background: #FBECEA; }
    </style>

    <div class="page-head">
        <div>
            <h1>Audit Log</h1>
            <p class="page-meta">Catatan terbaru dari atas. Nominal transaksi tidak ditampilkan; kuning menandakan aksi gagal, merah menandakan aksi diblokir.</p>
        </div>
    </div>

    <div class="card card-flush scroll">
        <div class="card-head">
            <h2>Aktivitas Sistem</h2>
            <span>{{ $logs->total() }} catatan tercatat</span>
        </div>
        @if (empty($rows))
            <div class="empty-state">
                <b>Belum ada catatan aktivitas</b>
                <p>Setiap perubahan data dan percobaan akses yang melewati aturan peran akan tercatat otomatis di sini.</p>
            </div>
        @else
            <table>
                <thead><tr><th scope="col">Waktu</th><th scope="col">Pelaku</th><th scope="col">Aktivitas</th><th scope="col">Hasil</th><th scope="col">IP</th><th scope="col">Keterangan</th></tr></thead>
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
            @include('partials.pagination', ['paginator' => $logs, 'perPageParam' => 'logs_per_page'])
        @endif
    </div>

    <div class="card card-flush scroll">
        <div class="card-head">
            <h2>Percobaan Login</h2>
            <span>{{ $attempts->total() }} catatan tercatat</span>
        </div>
        @if ($attempts->isEmpty())
            <div class="empty-state">
                <b>Belum ada catatan percobaan login</b>
                <p>Riwayat login berhasil dan gagal akan muncul otomatis saat pengguna masuk.</p>
            </div>
        @else
            <table>
                <thead><tr><th scope="col">Waktu</th><th scope="col">Email dicoba</th><th scope="col">Hasil</th><th scope="col">IP</th><th scope="col">Alasan</th></tr></thead>
                <tbody>
                @foreach ($attempts as $a)
                    <tr>
                        <td>{{ $a->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $a->email_attempted }}</td>
                        <td><span class="badge b-{{ $a->success ? 'success' : 'failed' }}">{{ $a->success ? 'Berhasil' : 'Gagal' }}</span></td>
                        <td>{{ $a->ip_address }}</td>
                        <td>{{ $a->failure_reason ?: '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $attempts, 'perPageParam' => 'attempts_per_page'])
        @endif
    </div>
@endsection
