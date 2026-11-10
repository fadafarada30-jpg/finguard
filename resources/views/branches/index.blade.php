@extends('layouts.app')
@section('title', 'Cabang - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Cabang" />

    <div class="mb-6 flex justify-end">
        <x-ui.button as="a" href="{{ route('branches.create') }}">
            <x-svg.plus class="size-5" />
            Tambah Cabang
        </x-ui.button>
    </div>

    @error('threshold')
        <div class="mb-6">
            <x-ui.alert variant="destructive">
                <x-svg.octagon-alert class="size-5" />
                <x-ui.alert.title>Gagal memperbarui batas approval</x-ui.alert.title>
                <x-ui.alert.description>{{ $message }}</x-ui.alert.description>
            </x-ui.alert>
        </div>
    @enderror

    <x-common.component-card title="Daftar Cabang" desc="Kelola cabang aktif dan batas nominal transaksi yang memerlukan persetujuan.">
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
            <div class="max-w-full overflow-x-auto">
                <table class="min-w-full">
                    <thead class="border-b border-gray-100 dark:border-white/5">
                        <tr>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Kode</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Nama & Alamat</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Pengguna</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Batas Approval (Rp)</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Status</th>
                            <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                        @foreach ($branches as $b)
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start text-sm font-semibold text-gray-800 sm:px-6 dark:text-white/90">
                                    <x-ui.badge color="primary" size="sm">{{ $b->branch_code }}</x-ui.badge>
                                </td>
                                <td class="px-5 py-4 text-start sm:px-6">
                                    <span class="block text-sm font-medium text-gray-800 dark:text-white/90">{{ $b->branch_name }}</span>
                                    @if ($b->address)
                                        <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{{ $b->address }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-600 sm:px-6 dark:text-gray-300">
                                    {{ $b->users_count }} akun
                                </td>
                                <td class="px-5 py-4 text-start sm:px-6">
                                    <form method="POST" action="{{ route('branches.threshold', $b->branch_id) }}" class="flex items-center gap-2">
                                        @csrf
                                        <x-ui.input type="number" name="threshold" min="1" step="1"
                                            :value="(int) ($b->approvalRule->amount_threshold ?? 0) ?: ''"
                                            class="h-9 w-40 py-1.5 text-sm" required />
                                        <x-ui.button type="submit" variant="outline" size="xs">
                                            Simpan
                                        </x-ui.button>
                                    </form>
                                </td>
                                <td class="px-5 py-4 text-start text-sm sm:px-6">
                                    <x-ui.badge size="sm" :color="$b->is_active ? 'success' : 'gray'">
                                        {{ $b->is_active ? 'aktif' : 'nonaktif' }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-5 py-4 text-end text-sm sm:px-6">
                                    <form method="POST" action="{{ route('branches.toggle', $b->branch_id) }}" class="inline">
                                        @csrf
                                        <x-ui.button type="submit" :variant="$b->is_active ? 'outline' : 'default'" size="xs">
                                            {{ $b->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </x-ui.button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </x-common.component-card>
@endsection
