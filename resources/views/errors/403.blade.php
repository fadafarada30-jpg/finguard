@extends('layouts.fullscreen-layout')
@section('title', '403 Akses Ditolak - FinGuard')

@section('content')
<div class="relative z-1 flex min-h-screen flex-col items-center justify-center overflow-hidden p-6">
    <x-common.common-grid-shape />
    <div class="mx-auto w-full max-w-md text-center">
        <div class="mx-auto mb-6 flex size-20 items-center justify-center rounded-2xl bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-400">
            <x-svg.octagon-alert class="size-10" />
        </div>

        <h1 class="mb-2 text-title-md font-bold text-gray-800 dark:text-white/90">403 — Akses Ditolak</h1>

        <p class="mt-3 mb-8 text-base text-gray-600 dark:text-gray-400">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman atau melakukan tindakan ini.' }}
        </p>

        <x-ui.button as="a" href="{{ url('/') }}" size="lg" variant="outline" class="bg-white dark:bg-gray-900">
            <x-svg.arrow-left class="size-4" />
            Kembali ke Dashboard
        </x-ui.button>
    </div>

    <p class="absolute start-1/2 bottom-6 -translate-x-1/2 text-center text-sm text-gray-500 rtl:translate-x-1/2 dark:text-gray-400">
        &copy; {{ date('Y') }} - FinGuard
    </p>
</div>
@endsection
