@extends('layouts.fullscreen-layout')
@section('title', '404 Halaman Tidak Ditemukan - FinGuard')

@section('content')
<div class="relative z-1 flex min-h-screen flex-col items-center justify-center overflow-hidden p-6">
    <x-common.common-grid-shape />
    <div class="mx-auto w-full max-w-60.5 text-center sm:max-w-118">
        <h1 class="mb-8 text-title-md font-bold text-gray-800 dark:text-white/90">ERROR</h1>

        <img src="/assets/images/error/404.svg" alt="404" class="mx-auto dark:hidden" width="472" height="152" />
        <img src="/assets/images/error/404-dark.svg" alt="404" class="mx-auto hidden dark:block" width="472" height="152" />

        <p class="mt-10 mb-6 text-base text-gray-700 sm:text-lg dark:text-gray-400">
            Halaman yang Anda cari tidak ditemukan.
        </p>

        <x-ui.button as="a" href="{{ url('/') }}" size="lg" variant="outline" class="bg-white dark:bg-gray-900">
            Kembali ke Dashboard
        </x-ui.button>
    </div>

    <p class="absolute start-1/2 bottom-6 -translate-x-1/2 text-center text-sm text-gray-500 rtl:translate-x-1/2 dark:text-gray-400">
        &copy; {{ date('Y') }} - FinGuard
    </p>
</div>
@endsection
