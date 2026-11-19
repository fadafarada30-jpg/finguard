@extends('layouts.app')
@section('title', 'Laporan - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Laporan Bulanan" />

    <!-- Filter Card -->
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-4">
            <div class="w-full sm:w-56">
                <x-ui.field.label for="month" class="mb-1.5">Bulan</x-ui.field.label>
                <x-ui.input id="month" type="month" name="month" :value="$month" />
            </div>

            @if (auth()->user()->hasRole('hq_admin'))
                <div class="w-full sm:w-72">
                    <x-ui.field.label for="branch_id" class="mb-1.5">Cabang</x-ui.field.label>
                    <select id="branch_id" name="branch_id"
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">Semua cabang (konsolidasi)</option>
                        @foreach ($branches as $b)
                            <option value="{{ $b->branch_id }}" @selected($branchId == $b->branch_id)>{{ $b->branch_name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <x-ui.button type="submit" size="lg">
                    Tampilkan
                </x-ui.button>
            </div>
        </form>
        @error('month')
            <p class="mt-2 text-sm text-error-500">Format bulan tidak valid.</p>
        @enderror
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 md:gap-6">
        <x-main.dashboard.ecommerce.metrics.metric-card
            title="Pemasukan"
            :value="'Rp ' . number_format($income, 0, ',', '.')">
            <x-slot:icon><x-svg.arrow-up class="text-success-500" /></x-slot:icon>
            <x-slot:badge>
                <x-ui.badge color="success" size="sm">Posted</x-ui.badge>
            </x-slot:badge>
        </x-main.dashboard.ecommerce.metrics.metric-card>

        <x-main.dashboard.ecommerce.metrics.metric-card
            title="Pengeluaran"
            :value="'Rp ' . number_format($expense, 0, ',', '.')">
            <x-slot:icon><x-svg.arrow-down class="text-error-500" /></x-slot:icon>
            <x-slot:badge>
                <x-ui.badge color="error" size="sm">Posted</x-ui.badge>
            </x-slot:badge>
        </x-main.dashboard.ecommerce.metrics.metric-card>

        <x-main.dashboard.ecommerce.metrics.metric-card
            title="Saldo"
            :value="'Rp ' . number_format($income - $expense, 0, ',', '.')">
            <x-slot:icon><x-svg.bar-chart /></x-slot:icon>
            <x-slot:badge>
                <x-ui.badge color="primary" size="sm">Net</x-ui.badge>
            </x-slot:badge>
        </x-main.dashboard.ecommerce.metrics.metric-card>
    </div>

    <p class="mt-3 mb-6 text-xs text-gray-500 dark:text-gray-400">
        * Hanya transaksi berstatus disetujui (posted) yang dihitung.
    </p>

    <div class="space-y-6">
        <x-common.component-card title="Per Kategori" desc="Rekapitulasi transaksi berdasarkan kategori pada periode terpilih.">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Kategori</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Tipe</th>
                                <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Jumlah Transaksi</th>
                                <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse ($byCategory as $row)
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-4 text-start text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                        {{ $row->name }}
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm sm:px-6">
                                        <x-ui.badge size="sm" :color="$row->type === 'income' ? 'success' : 'error'">
                                            {{ $row->type === 'income' ? 'pemasukan' : 'pengeluaran' }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-5 py-4 text-end text-sm tabular-nums text-gray-600 sm:px-6 dark:text-gray-300">
                                        {{ $row->n }}
                                    </td>
                                    <td class="px-5 py-4 text-end text-sm font-semibold tabular-nums text-gray-800 sm:px-6 dark:text-white/90">
                                        Rp {{ number_format($row->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                        Tidak ada data pada bulan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-common.component-card>

        @if ($perBranch->isNotEmpty())
            <x-common.component-card title="Konsolidasi per Cabang" desc="Perbandingan pemasukan, pengeluaran, dan saldo antar cabang pada bulan terpilih.">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                    <div class="max-w-full overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="border-b border-gray-100 dark:border-white/5">
                                <tr>
                                    <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Cabang</th>
                                    <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Pemasukan</th>
                                    <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Pengeluaran</th>
                                    <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Saldo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                @foreach ($perBranch as $row)
                                    <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                        <td class="px-5 py-4 text-start text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                            {{ $row->branch_name }}
                                        </td>
                                        <td class="px-5 py-4 text-end text-sm tabular-nums text-success-600 sm:px-6 dark:text-success-400">
                                            Rp {{ number_format($row->income, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-4 text-end text-sm tabular-nums text-error-600 sm:px-6 dark:text-error-400">
                                            Rp {{ number_format($row->expense, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-4 text-end text-sm font-semibold tabular-nums text-gray-800 sm:px-6 dark:text-white/90">
                                            Rp {{ number_format($row->income - $row->expense, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </x-common.component-card>
        @endif
    </div>
@endsection
