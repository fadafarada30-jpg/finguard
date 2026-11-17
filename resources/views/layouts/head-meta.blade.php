@php
    $pageMeta = config('page-meta.' . str_replace('.', '\.', '/' . trim(request()->path(), '/')));
    $metaTitle = $pageMeta['title'] ?? ($title ?? 'Dashboard') . ' | FinGuard';
    $metaDescription = $pageMeta['description'] ?? 'FinGuard - Sistem Manajemen Keuangan & Audit Multi-Cabang';
@endphp
<title>@hasSection('title')@yield('title')@else{{ $metaTitle }}@endif</title>
<meta name="description" content="{{ $metaDescription }}">
