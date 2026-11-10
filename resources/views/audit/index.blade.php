@extends('layouts.app')
@section('title', 'Audit Log - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Audit Log" />

    @php
        $statusColorMap = [
            'success' => 'success',
            'failed' => 'warning',
            'denied' => 'error',
        ];
    @endphp

    <div class="mb-6">
        <x-ui.alert variant="info">
            <x-svg.info-circle class="size-5" />
            <x-ui.alert.title>Catatan Keamanan & Privasi</x-ui.alert.title>
            <x-ui.alert.description>
                Menampilkan 100 catatan terbaru. Data nominal transaksi tidak ditampilkan di sini demi menjaga kerahasiaan finansial.
            </x-ui.alert.description>
        </x-ui.alert>
    </div>

    <div class="space-y-6">
        <x-common.component-card title="Aktivitas Sistem" desc="100 log aktivitas terbaru pada sistem FinGuard.">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Waktu</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">User ID</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Aksi</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Status</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">IP</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse ($logs as $l)
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-4 text-start text-sm tabular-nums text-gray-600 sm:px-6 dark:text-gray-300">
                                        {{ $l->created_at->format('d/m H:i:s') }}
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                        {{ $l->user_id ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm text-gray-800 sm:px-6 dark:text-white/90">
                                        <span class="font-medium">{{ $l->action }}</span>
                                        @if ($l->table_name)
                                            <span class="ms-1 text-xs text-gray-500 dark:text-gray-400">({{ $l->table_name }}#{{ $l->record_id }})</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm sm:px-6">
                                        <x-ui.badge size="sm" :color="$statusColorMap[$l->status] ?? 'gray'">
                                            {{ $l->status }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm font-mono text-gray-600 sm:px-6 dark:text-gray-400">
                                        {{ $l->ip_address }}
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm text-gray-600 sm:px-6 dark:text-gray-300">
                                        {{ $l->details ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                        Belum ada log aktivitas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-common.component-card>

        <x-common.component-card title="Percobaan Login" desc="100 riwayat percobaan autentikasi terbaru.">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-white/5">
                            <tr>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Waktu</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Email Dicoba</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Hasil</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">IP</th>
                                <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse ($attempts as $a)
                                <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-5 py-4 text-start text-sm tabular-nums text-gray-600 sm:px-6 dark:text-gray-300">
                                        {{ $a->created_at->format('d/m H:i:s') }}
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                        {{ $a->email_attempted }}
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm sm:px-6">
                                        <x-ui.badge size="sm" :color="$a->success ? 'success' : 'warning'">
                                            {{ $a->success ? 'berhasil' : 'gagal' }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm font-mono text-gray-600 sm:px-6 dark:text-gray-400">
                                        {{ $a->ip_address }}
                                    </td>
                                    <td class="px-5 py-4 text-start text-sm text-gray-600 sm:px-6 dark:text-gray-300">
                                        {{ $a->failure_reason ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                        Belum ada riwayat percobaan login.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </x-common.component-card>
    </div>
@endsection
