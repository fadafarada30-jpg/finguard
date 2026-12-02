@extends('layouts.app')
@section('title', 'Transaksi #' . $transaction->transaction_id . ' - FinGuard')

@section('content')
    @php
        $t = $transaction;
        $fmt = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('d/m/Y H:i') : null;
        $roleLabel = ['hq_admin' => 'Admin Pusat', 'branch_admin' => 'Admin Cabang', 'staff' => 'Staf', 'auditor' => 'Auditor'];
        $statusLabel = ['pending_approval' => 'Menunggu persetujuan', 'posted' => 'Tercatat', 'voided' => 'Dibatalkan'];
        $typeLabel = ['income' => 'Pemasukan', 'expense' => 'Pengeluaran'];
        $approver = $t->approved_by ? ($actors[$t->approved_by] ?? null) : null;
        $voider = $t->voided_by ? ($actors[$t->voided_by] ?? null) : null;
        $voided = $t->status === 'voided';
        $pending = $t->status === 'pending_approval';
    @endphp

    <style>
        .dt-back { display:inline-flex; align-items:center; gap:6px; font-size:13.5px; font-weight:500; margin-bottom:16px; text-decoration:none; }
        .dt-back:hover { text-decoration:underline; text-underline-offset:3px; }
        .dt-head { display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:26px; padding-bottom:20px; border-bottom:1px solid var(--line); }
        .dt-head h1 { margin:0; }
        .dt-grid { display:grid; grid-template-columns:minmax(0,1.45fr) minmax(0,1fr); gap:22px; align-items:start; }
        .dt-grid .card { margin-bottom:0; }
        .dt-stack > .card + .card { margin-top:20px; }
        .dt-amt { font-size:32px; font-weight:600; letter-spacing:-.02em; line-height:1.15; }
        .dt-amt small { font-size:15px; font-weight:500; color:var(--ink-2); margin-right:6px; }
        .dt-sub { color:var(--ink-2); font-size:14px; margin:6px 0 20px; padding-bottom:18px; border-bottom:1px solid var(--line-soft); }
        dl.dt-kv { display:grid; grid-template-columns:180px minmax(0,1fr); margin:0; }
        dl.dt-kv dt { color:var(--ink-2); font-size:13.5px; padding:13px 0; border-bottom:1px solid var(--line-soft); }
        dl.dt-kv dd { margin:0; padding:13px 0; border-bottom:1px solid var(--line-soft); overflow-wrap:anywhere; }
        dl.dt-kv dt:last-of-type, dl.dt-kv dd:last-of-type { border-bottom:0; }
        .dt-tl { list-style:none; margin:14px 0 0; padding:0; }
        .dt-tl li { position:relative; padding:0 0 18px 26px; font-size:13.5px; }
        .dt-tl li:last-child { padding-bottom:0; }
        .dt-tl li::before { content:""; position:absolute; left:5px; top:5px; width:10px; height:10px; border-radius:999px; background:var(--accent); }
        .dt-tl li::after { content:""; position:absolute; left:9.5px; top:18px; bottom:-3px; width:1px; background:var(--line); }
        .dt-tl li:last-child::after { display:none; }
        .dt-tl li.wait::before { background:#fff; border:2px solid #B7791F; width:12px; height:12px; left:4px; top:4px; }
        .dt-tl li.neg::before { background:var(--neg); }
        .dt-tl small { display:block; color:var(--ink-3); font-size:12.5px; margin-top:2px; }
        .dt-void { border-color:#E4B4AE; background:#FFFBF9; }
        .dt-void h2 { color:var(--neg); }
        .dt-void p, .dt-note { margin:0 0 10px; color:var(--ink-2); font-size:13.5px; }
        .dt-void textarea { min-height:104px; resize:vertical; }
        .dt-hint { font-size:12.5px; color:var(--ink-3); margin-top:6px; }
        .dt-act form { margin:0; }
        @media (max-width:920px) {
            .dt-grid { grid-template-columns:1fr; gap:18px; }
            dl.dt-kv { grid-template-columns:130px minmax(0,1fr); }
        }
    </style>

    <a class="dt-back" href="{{ route('transactions.index') }}">&larr; Kembali ke daftar transaksi</a>
    <div class="dt-head">
        <h1>Transaksi #{{ $t->transaction_id }}</h1>
        <span class="badge b-{{ $t->status }}">{{ $statusLabel[$t->status] ?? $t->status }}</span>
    </div>

    @error('action') <div class="alert-err" role="alert">{{ $message }}</div> @enderror

    <div class="dt-grid">
        <div>
            <section class="card" aria-label="Rincian transaksi">
                <div class="dt-amt"><small>Rp</small>{{ number_format($t->amount, 0, ',', '.') }}</div>
                <div class="dt-sub">{{ $typeLabel[$t->type] ?? $t->type }} &middot; {{ $t->category->name }}</div>
                <dl class="dt-kv">
                    <dt>Cabang</dt><dd>{{ $t->branch->branch_name }}</dd>
                    <dt>Tanggal transaksi</dt><dd>{{ $t->transaction_date->format('d/m/Y') }}</dd>
                    <dt>Kategori</dt><dd>{{ $t->category->name }}</dd>
                    <dt>Tipe</dt><dd><span class="badge b-{{ $t->type }}">{{ $typeLabel[$t->type] ?? $t->type }}</span></dd>
                    <dt>Deskripsi</dt><dd>{{ $t->description ?: '-' }}</dd>
                    <dt>Dibuat oleh</dt><dd>{{ $t->creator->name }}</dd>
                    @if ($voided)
                        <dt>Alasan void</dt><dd>{{ $t->void_reason }}</dd>
                    @endif
                </dl>
            </section>
        </div>

        <div class="dt-stack">
            <section class="card" aria-labelledby="riwayat">
                <h2 id="riwayat">Riwayat</h2>
                <ul class="dt-tl">
                    <li>Dibuat oleh {{ $t->creator->name }}<small>{{ $fmt($t->created_at) ?? '-' }}</small></li>
                    @if ($pending)
                        <li class="wait">Menunggu persetujuan<small>Belum ada keputusan</small></li>
                    @elseif ($t->approved_by)
                        <li>Disetujui oleh {{ $approver['name'] ?? 'akun tidak ditemukan' }}@if ($approver) ({{ $roleLabel[$approver['role']] ?? $approver['role'] }})@endif<small>{{ $fmt($t->approved_at) ?? '-' }}</small></li>
                    @elseif (! $voided)
                        <li>Tercatat langsung<small>Nominal di bawah batas persetujuan, tidak perlu disetujui</small></li>
                    @endif
                    @if ($voided)
                        <li class="neg">Dibatalkan oleh {{ $voider['name'] ?? 'akun tidak ditemukan' }}@if ($voider) ({{ $roleLabel[$voider['role']] ?? $voider['role'] }})@endif<small>{{ $fmt($t->voided_at) ?? '-' }}</small></li>
                    @endif
                </ul>
            </section>

            @if ($pending)
                <section class="card dt-act" aria-labelledby="setuju">
                    <h2 id="setuju">Persetujuan</h2>
                    <p class="dt-note">Transaksi ini menunggu persetujuan. Admin Pusat hanya menangani transaksi mulai Rp {{ number_format($hqMin, 0, ',', '.') }}, sisanya disetujui Admin Cabang.</p>
                    @can('approve', $t)
                        <form method="POST" action="{{ route('transactions.approve', $t->transaction_id) }}">
                            @csrf
                            <button class="btn" type="submit">Setujui transaksi</button>
                        </form>
                    @else
                        <p class="dt-note">Anda tidak perlu melakukan apa pun. Statusnya akan berubah setelah admin memutuskan.</p>
                    @endcan
                </section>
            @endif

            @if ($voided)
                <section class="card" aria-labelledby="terkunci">
                    <h2 id="terkunci">Transaksi sudah dibatalkan</h2>
                    <p class="dt-note">Transaksi tidak bisa diedit atau dihapus. Pembatalan tersimpan beserta alasan dan pelakunya.</p>
                </section>
            @else
                @can('void', $t)
                    <section class="card dt-void" aria-labelledby="void">
                        <h2 id="void">Batalkan transaksi (void)</h2>
                        <p>Transaksi tidak bisa diedit atau dihapus. Kalau ada yang salah, batalkan dengan alasan, lalu input ulang. Jejaknya tersimpan.</p>
                        <form method="POST" action="{{ route('transactions.void', $t->transaction_id) }}" onsubmit="return confirm('Batalkan transaksi ini? Transaksi tidak bisa diedit lagi.');">
                            @csrf
                            <label for="void_reason">Alasan pembatalan</label>
                            <textarea id="void_reason" name="void_reason" minlength="5" maxlength="255" required>{{ old('void_reason') }}</textarea>
                            @error('void_reason') <div class="err">{{ $message }}</div> @enderror
                            <div class="dt-hint">Wajib diisi, 5 sampai 255 karakter.</div>
                            <button class="btn btn-danger" type="submit">Void transaksi</button>
                        </form>
                    </section>
                @endcan
            @endif
        </div>
    </div>
@endsection
