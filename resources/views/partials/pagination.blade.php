@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator $paginator */
    $perPageParam = $perPageParam ?? 'per_page';
    $perPageValue = (int) $paginator->perPage();
    $pageName = $paginator->getPageName();
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $total = $paginator->total();
    $from = $paginator->firstItem() ?? 0;
    $to = $paginator->lastItem() ?? 0;

    $pages = [];
    if ($last <= 7) {
        $pages = range(1, max(1, $last));
    } else {
        $pages = [1];
        $start = max(2, $current - 1);
        $end = min($last - 1, $current + 1);
        if ($start > 2) { $pages[] = '...'; }
        for ($i = $start; $i <= $end; $i++) { $pages[] = $i; }
        if ($end < $last - 1) { $pages[] = '...'; }
        $pages[] = $last;
    }
@endphp

@if ($total > 0)
    <div class="pager">
        <div class="pager-left">
            <span>Menampilkan {{ $from }}-{{ $to }} dari {{ $total }} data</span>
            <form method="GET" action="{{ url()->current() }}" class="pager-size">
                @foreach (request()->except([$perPageParam, $pageName]) as $k => $v)
                    @if (! is_array($v))
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach
                <label for="pp-{{ $pageName }}">Tampilkan</label>
                <select id="pp-{{ $pageName }}" name="{{ $perPageParam }}" onchange="this.form.submit()">
                    @foreach ([10, 25, 50] as $opt)
                        <option value="{{ $opt }}" @selected($perPageValue === $opt)>{{ $opt }} / hal</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if ($last > 1)
            <nav class="pager-nav" aria-label="Navigasi halaman">
                @if ($paginator->onFirstPage())
                    <span class="pager-btn off" aria-disabled="true">Sebelumnya</span>
                @else
                    <a class="pager-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                @endif

                @foreach ($pages as $p)
                    @if ($p === '...')
                        <span class="pager-dots" aria-hidden="true">&hellip;</span>
                    @elseif ($p === $current)
                        <span class="pager-btn cur" aria-current="page">{{ $p }}</span>
                    @else
                        <a class="pager-btn" href="{{ $paginator->url($p) }}">{{ $p }}</a>
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a class="pager-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
                @else
                    <span class="pager-btn off" aria-disabled="true">Berikutnya</span>
                @endif
            </nav>
        @endif
    </div>
@endif
