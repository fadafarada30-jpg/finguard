@extends('layouts.app')
@section('title', 'Persetujuan - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Menunggu Persetujuan" />

    @if (auth()->user()->hasRole('hq_admin'))
        <div class="mb-6">
            <x-ui.alert variant="info">
                <x-svg.info-circle class="size-5" />
                <x-ui.alert.title>Batas Persetujuan Admin Pusat</x-ui.alert.title>
                <x-ui.alert.description>
                    Admin pusat hanya menyetujui transaksi dengan nominal minimal Rp {{ number_format($hqMin, 0, ',', '.') }}.
                </x-ui.alert.description>
            </x-ui.alert>
        </div>
    @endif

    @error('action')
        <div class="mb-6">
            <x-ui.alert variant="destructive">
                <x-svg.octagon-alert class="size-5" />
                <x-ui.alert.title>Gagal memproses</x-ui.alert.title>
                <x-ui.alert.description>{{ $message }}</x-ui.alert.description>
            </x-ui.alert>
        </div>
    @enderror

    <x-common.component-card title="Daftar Transaksi Menunggu Persetujuan" desc="Tinjau dan setujui transaksi yang melewati batas nominal otorisasi.">
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
            <div class="max-w-full overflow-x-auto">
                <table class="min-w-full">
                    <thead class="border-b border-gray-100 dark:border-white/5">
                        <tr>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">ID</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Tanggal</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Cabang</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Kategori</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Dibuat oleh</th>
                            <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Nominal</th>
                            <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                        @forelse ($items as $t)
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start text-sm font-medium sm:px-6">
                                    <a href="{{ route('transactions.show', $t->transaction_id) }}" class="text-brand-500 hover:text-brand-600 hover:underline dark:text-brand-400">
                                        #{{ $t->transaction_id }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-600 sm:px-6 dark:text-gray-300">
                                    {{ $t->transaction_date->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                    {{ $t->branch->branch_name }}
                                </td>
                                <td class="px-5 py-4 text-start text-sm sm:px-6">
                                    <x-ui.badge size="sm" :color="$t->type === 'income' ? 'success' : 'error'">
                                        {{ $t->category->name }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                    {{ $t->creator->name }}
                                </td>
                                <td class="px-5 py-4 text-end text-sm font-medium tabular-nums text-gray-800 sm:px-6 dark:text-white/90">
                                    Rp {{ number_format($t->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 text-end text-sm sm:px-6">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('approve', $t)
                                            <form method="POST" action="{{ route('transactions.approve', $t->transaction_id) }}" class="inline">
                                                @csrf
                                                <x-ui.button type="submit" size="xs">
                                                    <x-svg.check class="size-3.5" />
                                                    Setujui
                                                </x-ui.button>
                                            </form>
                                        @endcan
                                        <x-ui.button as="a" href="{{ route('transactions.show', $t->transaction_id) }}" variant="outline" size="xs">
                                            Detail
                                        </x-ui.button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                    Tidak ada transaksi yang menunggu persetujuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-common.component-card>
@endsection
