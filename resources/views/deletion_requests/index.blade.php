@extends('layouts.app')
@section('title', 'Permintaan Hapus - FinGuard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Permintaan Hapus</h1>
            <p class="page-meta">Penghapusan cabang dan admin cabang harus disetujui admin pusat lain. Data disembunyikan, riwayat dan audit log tetap tersimpan.</p>
        </div>
    </div>

    @error('delete') <div class="alert-err" role="alert">{{ $message }}</div> @enderror

    <div class="card card-flush scroll">
        <div class="card-head">
            <h2>Menunggu Keputusan</h2>
            <span>{{ $pending->total() }} permintaan aktif</span>
        </div>
        @if ($pending->isEmpty())
            <div class="empty-state">
                <b>Tidak ada permintaan hapus yang menunggu</b>
                <p>Pengajuan penghapusan cabang atau admin cabang dari halaman pengelolaan akan muncul di sini.</p>
            </div>
        @else
            <table>
                <thead><tr><th scope="col">Data</th><th scope="col">Diajukan oleh</th><th scope="col">Alasan</th><th scope="col">Tanggal</th><th scope="col">Keputusan</th></tr></thead>
                <tbody>
                @foreach ($pending as $r)
                    <tr>
                        <td>{{ $label($r) }}</td>
                        <td>{{ $users[$r->requested_by]->name ?? '-' }}</td>
                        <td>{{ $r->reason }}</td>
                        <td>{{ $r->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            @if ((int) $r->requested_by === (int) $meId)
                                <span class="muted">Menunggu admin pusat lain</span>
                            @else
                                <div class="row">
                                    <form class="inline js-setuju" method="POST" action="{{ route('deletion-requests.approve', $r->request_id) }}" data-nama="{{ $label($r) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-danger" type="submit">Setujui hapus</button>
                                    </form>
                                    <form class="row" method="POST" action="{{ route('deletion-requests.reject', $r->request_id) }}">
                                        @csrf
                                        <input type="text" name="note" maxlength="255" placeholder="Catatan (opsional)" aria-label="Catatan penolakan untuk {{ $label($r) }}" style="width:210px">
                                        <button class="btn btn-sm btn-light" type="submit">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $pending, 'perPageParam' => 'pending_per_page'])
        @endif
    </div>

    <div class="card card-flush scroll">
        <div class="card-head">
            <h2>Riwayat Keputusan</h2>
            <span>{{ $history->total() }} keputusan tercatat</span>
        </div>
        @if ($history->isEmpty())
            <div class="empty-state">
                <b>Belum ada riwayat keputusan</b>
                <p>Permintaan yang telah disetujui atau ditolak akan tercatat di tabel ini.</p>
            </div>
        @else
            <table>
                <thead><tr><th scope="col">Data</th><th scope="col">Diajukan oleh</th><th scope="col">Diputuskan oleh</th><th scope="col">Hasil</th><th scope="col">Waktu</th><th scope="col">Catatan</th></tr></thead>
                <tbody>
                @foreach ($history as $r)
                    <tr>
                        <td>{{ $label($r) }}</td>
                        <td>{{ $users[$r->requested_by]->name ?? '-' }}</td>
                        <td>{{ $users[$r->decided_by]->name ?? '-' }}</td>
                        <td><span class="badge b-{{ $r->status === 'approved' ? 'voided' : 'inactive' }}">{{ $r->status === 'approved' ? 'Dihapus' : 'Ditolak' }}</span></td>
                        <td>{{ $r->decided_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $r->decision_note ?: '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('partials.pagination', ['paginator' => $history, 'perPageParam' => 'history_per_page'])
        @endif
    </div>

    <script>
        document.querySelectorAll('.js-setuju').forEach(function (f) {
            f.addEventListener('submit', function (e) {
                if (!confirm('Setujui penghapusan: ' + f.dataset.nama + '? Data akan disembunyikan dan akunnya tidak bisa dipakai lagi.')) e.preventDefault();
            });
        });
    </script>
@endsection
