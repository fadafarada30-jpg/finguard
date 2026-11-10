@extends('layouts.app')
@section('title', 'Admin Cabang - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Admin Cabang" />

    <div class="mb-6 flex justify-end">
        <x-ui.button as="a" href="{{ route('branch-admins.create') }}">
            <x-svg.plus class="size-5" />
            Tambah Admin Cabang
        </x-ui.button>
    </div>

    <x-common.component-card title="Daftar Admin Cabang" desc="Kelola akun kepala/admin untuk masing-masing cabang.">
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/5 dark:bg-white/3">
            <div class="max-w-full overflow-x-auto">
                <table class="min-w-full">
                    <thead class="border-b border-gray-100 dark:border-white/5">
                        <tr>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Nama</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Email</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Cabang</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Status</th>
                            <th class="px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Login Terakhir</th>
                            <th class="px-5 py-3 text-end text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                        @forelse ($admins as $a)
                            @php
                                $initials = mb_strtoupper(mb_substr(implode('', array_map(fn ($n) => mb_substr($n, 0, 1), explode(' ', $a->name))), 0, 2));
                            @endphp
                            <tr class="transition hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-start sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                            {{ $initials }}
                                        </span>
                                        <span class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $a->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-600 sm:px-6 dark:text-gray-300">
                                    {{ $a->email }}
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                    {{ $a->branch?->branch_name ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-start text-sm sm:px-6">
                                    <x-ui.badge size="sm" :color="$a->status === 'active' ? 'success' : 'gray'">
                                        {{ $a->status }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-5 py-4 text-start text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                    {{ $a->last_login_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-end text-sm sm:px-6">
                                    <form method="POST" action="{{ route('branch-admins.toggle', $a->user_id) }}" class="inline">
                                        @csrf
                                        <x-ui.button type="submit" :variant="$a->status === 'active' ? 'outline' : 'default'" size="xs">
                                            {{ $a->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </x-ui.button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                    Belum ada admin cabang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-common.component-card>
@endsection
