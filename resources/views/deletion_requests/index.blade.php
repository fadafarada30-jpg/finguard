@extends('layouts.app')
@section('title', 'Permintaan Hapus - FinGuard')

@section('content')
    <h1>Permintaan hapus</h1>
    <p class="muted">Penghapusan cabang dan admin cabang harus disetujui admin pusat lain. Data yang dihapus disembunyikan, riwayat dan audit log tetap ada.</p>
    @error('delete') <div class="err" role="alert">{{ $message }}</div> @enderror

    <h2>Menunggu keputusan</h2>
    <div class="card scroll">
        <table>
            <thead><tr><th scope="col">Data</th><th scope="col">Diajukan oleh</th><th scope="col">Alasan</th><th scope="col">Tanggal</th><th scope="col">Keputusan</th></tr></thead>
            <tbody>
            @forelse ($pending as $r)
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
            @empty
                <tr><td colspan="5" class="muted">Tidak ada permintaan yang menunggu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <h2>Riwayat keputusan</h2>
    <div class="card scroll">
        <table>
            <thead><tr><th scope="col">Data</th><th scope="col">Diajukan oleh</th><th scope="col">Diputuskan oleh</th><th scope="col">Hasil</th><th scope="col">Waktu</th><th scope="col">Catatan</th></tr></thead>
            <tbody>
            @forelse ($history as $r)
                <tr>
                    <td>{{ $label($r) }}</td>
                    <td>{{ $users[$r->requested_by]->name ?? '-' }}</td>
                    <td>{{ $users[$r->decided_by]->name ?? '-' }}</td>
                    <td><span class="badge b-{{ $r->status === 'approved' ? 'voided' : 'inactive' }}">{{ $r->status === 'approved' ? 'dihapus' : 'ditolak' }}</span></td>
                    <td>{{ $r->decided_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $r->decision_note }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada keputusan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <script>
        document.querySelectorAll('.js-setuju').forEach(function (f) {
            f.addEventListener('submit', function (e) {
                if (!confirm('Setujui penghapusan: ' + f.dataset.nama + '? Data akan disembunyikan dan akunnya tidak bisa dipakai lagi.')) e.preventDefault();
            });
        });
    </script>
@endsection
