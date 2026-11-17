{{-- Tombol "Ajukan hapus". Parameter: $type (branch|branch_admin), $id, $name, $pending (bool), $blocked (alasan atau null) --}}
@php $target = ($type === 'branch' ? 'cabang ' : 'admin ') . $name; @endphp
@if ($pending)
    <span class="badge b-pending_approval">Menunggu persetujuan hapus</span>
@elseif ($blocked)
    <button class="btn btn-sm btn-danger" type="button" disabled title="{{ $blocked }}" aria-label="Ajukan hapus {{ $target }} (tidak bisa: {{ $blocked }})">Ajukan hapus</button>
@else
    <details class="ajukan">
        <summary class="btn btn-sm btn-danger" aria-label="Ajukan hapus {{ $target }}">Ajukan hapus</summary>
        <form class="ajukan-form" method="POST" action="{{ route('deletion-requests.store') }}">
            @csrf
            <input type="hidden" name="entity_type" value="{{ $type }}">
            <input type="hidden" name="entity_id" value="{{ $id }}">
            <label for="alasan-{{ $type }}-{{ $id }}">Alasan penghapusan {{ $target }}</label>
            <input id="alasan-{{ $type }}-{{ $id }}" type="text" name="reason" minlength="5" maxlength="255" required>
            <p class="muted" style="margin:6px 0 0;font-size:12.5px">Harus disetujui admin pusat lain.</p>
            <button class="btn btn-sm btn-danger" type="submit" style="margin-top:8px">Kirim permintaan</button>
        </form>
    </details>
@endif
