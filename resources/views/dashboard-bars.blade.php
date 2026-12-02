@php
    $rows  = $rows ?? [];
    $la    = $la ?? 'Pemasukan';
    $lb    = $lb ?? 'Pengeluaran';
    $mxRow = max(1, max(array_merge(array_column($rows, 'a'), array_column($rows, 'b')) ?: [1]));
    $ringkas = [];
    foreach ($rows as $row) { $ringkas[] = $row['label'] . ': ' . $la . ' ' . $row['va'] . ', ' . $lb . ' ' . $row['vb']; }
@endphp
<div class="d-leg"><span><i style="background:var(--accent)"></i>{{ $la }}</span><span><i style="background:#6E7D8B"></i>{{ $lb }}</span></div>
<div class="d-chart" role="img" aria-label="Grafik batang. {{ implode('. ', $ringkas) }}" style="--n:{{ max(1, count($rows)) }}">
    @foreach ($rows as $row)
        <div class="d-col">
            <div class="d-bars">
                <div class="d-b a"><em>{{ $row['va'] }}</em><i style="--h:{{ round($row['a'] / $mxRow * 84) }}%"></i></div>
                <div class="d-b b"><em>{{ $row['vb'] }}</em><i style="--h:{{ round($row['b'] / $mxRow * 84) }}%"></i></div>
            </div>
            <div class="d-lab" title="{{ $row['label'] }}">{{ $row['label'] }}</div>
        </div>
    @endforeach
</div>
