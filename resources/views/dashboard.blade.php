@extends('layouts.app')
@section('title', 'Dashboard - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Dashboard" />

    <!-- Welcome Banner -->
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-800 dark:text-white/90">
                    Halo, {{ $user->name }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Role: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $user->role->role_name }}</span>
                    <span class="mx-1.5">•</span>
                    @if ($user->branch)
                        Cabang: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $user->branch->branch_name }}</span>
                    @else
                        <span class="font-medium text-gray-700 dark:text-gray-300">Semua cabang</span>
                    @endif
                </p>
            </div>

            @if ($user->hasRole('staff'))
                <div>
                    <x-ui.button as="a" href="{{ route('transactions.create') }}">
                        <x-svg.plus class="size-5" />
                        Input Transaksi Baru
                    </x-ui.button>
                </div>
            @endif
        </div>
    </div>

    @if ($user->hasRole('auditor'))
        <!-- Security Metrics for Auditor -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 md:gap-6">
            <x-main.dashboard.ecommerce.metrics.metric-card
                title="Login gagal (24 jam)"
                :value="(string) $failedLogins">
                <x-slot:icon><x-svg.alert /></x-slot:icon>
                <x-slot:badge>
                    <x-ui.badge color="warning" size="sm">24 Jam</x-ui.badge>
                </x-slot:badge>
            </x-main.dashboard.ecommerce.metrics.metric-card>

            <x-main.dashboard.ecommerce.metrics.metric-card
                title="Akses ditolak (24 jam)"
                :value="(string) $deniedAccess">
                <x-slot:icon><x-svg.octagon-alert /></x-slot:icon>
                <x-slot:badge>
                    <x-ui.badge color="error" size="sm">Keamanan</x-ui.badge>
                </x-slot:badge>
            </x-main.dashboard.ecommerce.metrics.metric-card>

            <x-main.dashboard.ecommerce.metrics.metric-card
                title="Akun terkunci saat ini"
                :value="(string) $lockedAccounts">
                <x-slot:icon><x-svg.key /></x-slot:icon>
                <x-slot:badge>
                    <x-ui.badge color="gray" size="sm">Aktif</x-ui.badge>
                </x-slot:badge>
            </x-main.dashboard.ecommerce.metrics.metric-card>
        </div>

        <div class="mt-6">
            <x-ui.alert variant="info">
                <x-svg.info-circle class="size-5" />
                <x-ui.alert.title>Informasi Akses Auditor</x-ui.alert.title>
                <x-ui.alert.description>
                    Sebagai auditor, Anda tidak memiliki akses ke data transaksi. Silakan buka halaman <a href="{{ route('audit.index') }}">Audit Log</a> untuk memantau aktivitas sistem dan percobaan login.
                </x-ui.alert.description>
            </x-ui.alert>
        </div>
    @else
        <!-- Financial Metrics -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
            <x-main.dashboard.ecommerce.metrics.metric-card
                title="Pemasukan (disetujui)"
                :value="'Rp ' . number_format($income, 0, ',', '.')">
                <x-slot:icon><x-svg.arrow-up class="text-success-500" /></x-slot:icon>
                <x-slot:badge>
                    <x-ui.badge color="success" size="sm">Posted</x-ui.badge>
                </x-slot:badge>
            </x-main.dashboard.ecommerce.metrics.metric-card>

            <x-main.dashboard.ecommerce.metrics.metric-card
                title="Pengeluaran (disetujui)"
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

            <x-main.dashboard.ecommerce.metrics.metric-card
                title="Menunggu persetujuan"
                :value="(string) $pending">
                <x-slot:icon><x-svg.time /></x-slot:icon>
                <x-slot:badge>
                    @if ($user->hasRole('branch_admin', 'hq_admin'))
                        <a href="{{ route('approvals.index') }}" class="text-xs font-medium text-brand-500 hover:text-brand-600 hover:underline dark:text-brand-400">
                            Lihat daftar →
                        </a>
                    @else
                        <x-ui.badge color="warning" size="sm">Pending</x-ui.badge>
                    @endif
                </x-slot:badge>
            </x-main.dashboard.ecommerce.metrics.metric-card>
        </div>

        @if ($user->hasRole('hq_admin'))
            <div class="mt-6">
                <x-common.component-card title="Laporan Konsolidasi per Cabang" desc="Ringkasan pemasukan, pengeluaran, dan saldo transaksi yang telah disetujui (posted) di setiap cabang.">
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
                                    @forelse ($perBranch as $row)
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
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-5 py-6 text-center text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                                Belum ada data transaksi cabang.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </x-common.component-card>
            </div>
        @endif
    @endif
@endsection
