@extends('layouts.app')
@section('title', 'Transaksi #' . $transaction->transaction_id . ' - FinGuard')

@section('content')
    <x-common.page-breadcrumb :pageTitle="'Transaksi #' . $transaction->transaction_id" />

    @php
        $statusColorMap = [
            'posted' => 'success',
            'pending_approval' => 'warning',
            'voided' => 'error',
        ];
    @endphp

    @error('action')
        <div class="mb-6">
            <x-ui.alert variant="destructive">
                <x-svg.octagon-alert class="size-5" />
                <x-ui.alert.title>Gagal memproses aksi</x-ui.alert.title>
                <x-ui.alert.description>{{ $message }}</x-ui.alert.description>
            </x-ui.alert>
        </div>
    @enderror

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <div class="xl:col-span-8">
            <x-common.component-card :title="'Detail Transaksi #' . $transaction->transaction_id" desc="Informasi lengkap transaksi dan status otorisasi.">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-white/5">
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            <tr>
                                <th class="w-48 bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Cabang</th>
                                <td class="px-5 py-3.5 text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">{{ $transaction->branch->branch_name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Tanggal</th>
                                <td class="px-5 py-3.5 text-sm text-gray-700 sm:px-6 dark:text-gray-300">{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Kategori</th>
                                <td class="px-5 py-3.5 text-sm sm:px-6">
                                    <x-ui.badge size="sm" :color="$transaction->type === 'income' ? 'success' : 'error'">
                                        {{ $transaction->category->name }} ({{ $transaction->type }})
                                    </x-ui.badge>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Nominal</th>
                                <td class="px-5 py-3.5 text-base font-bold tabular-nums text-gray-900 sm:px-6 dark:text-white">
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Deskripsi</th>
                                <td class="px-5 py-3.5 text-sm text-gray-700 sm:px-6 dark:text-gray-300">{{ $transaction->description ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Dibuat oleh</th>
                                <td class="px-5 py-3.5 text-sm text-gray-700 sm:px-6 dark:text-gray-300">{{ $transaction->creator->name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Status</th>
                                <td class="px-5 py-3.5 text-sm sm:px-6">
                                    <x-ui.badge size="sm" :color="$statusColorMap[$transaction->status] ?? 'gray'">
                                        {{ $transaction->status }}
                                    </x-ui.badge>
                                </td>
                            </tr>
                            @if ($transaction->status === 'voided')
                                <tr>
                                    <th class="bg-gray-50/50 px-5 py-3.5 text-start text-xs font-medium text-gray-500 sm:px-6 dark:bg-white/2 dark:text-gray-400">Alasan void</th>
                                    <td class="px-5 py-3.5 text-sm font-medium text-error-600 sm:px-6 dark:text-error-400">{{ $transaction->void_reason }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @if ($transaction->status === 'pending_approval')
                        @can('approve', $transaction)
                            <form method="POST" action="{{ route('transactions.approve', $transaction->transaction_id) }}" class="inline">
                                @csrf
                                <x-ui.button type="submit">
                                    <x-svg.check class="size-4" />
                                    Setujui Transaksi
                                </x-ui.button>
                            </form>
                        @endcan
                    @endif

                    <x-ui.button as="a" href="{{ route('transactions.index') }}" variant="outline">
                        <x-svg.arrow-left class="size-4" />
                        Kembali
                    </x-ui.button>
                </div>
            </x-common.component-card>
        </div>

        @if ($transaction->status !== 'voided')
            @can('void', $transaction)
                <div class="xl:col-span-4">
                    <x-common.component-card title="Batalkan (Void) Transaksi" desc="Tindakan void bersifat permanen dan wajib menyertakan alasan.">
                        <form method="POST" action="{{ route('transactions.void', $transaction->transaction_id) }}" class="space-y-4">
                            @csrf
                            <x-ui.field>
                                <x-ui.field.label for="void_reason">Alasan void (wajib) <span class="text-error-500">*</span></x-ui.field.label>
                                <x-ui.input id="void_reason" type="text" name="void_reason" maxlength="255" :value="old('void_reason')" placeholder="Minimal 5 karakter..." required />
                                @error('void_reason')
                                    <x-ui.field.error>{{ $message }}</x-ui.field.error>
                                @enderror
                            </x-ui.field>

                            <x-ui.button type="submit" variant="destructive" class="w-full">
                                <x-svg.trash-bin class="size-4" />
                                Void Transaksi
                            </x-ui.button>
                        </form>
                    </x-common.component-card>
                </div>
            @endcan
        @endif
    </div>
@endsection
