@auth
@php
    $currentUser = auth()->user();
    $initials = mb_strtoupper(mb_substr(implode('', array_map(fn ($n) => mb_substr($n, 0, 1), explode(' ', $currentUser->name))), 0, 2));
@endphp
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger class="dropdown-toggle flex items-center text-gray-700 dark:text-gray-400">
        <span class="me-3 flex h-11 w-11 items-center justify-center overflow-hidden rounded-full bg-brand-50 text-sm font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
            {{ $initials }}
        </span>

        <span class="me-1 block text-sm font-medium text-gray-800 dark:text-white/90">{{ $currentUser->name }}</span>

        <x-svg.chevron-down class="size-5 text-gray-500 duration-200 dark:text-gray-400" x-bind:class="open ? 'rotate-180' : 'rotate-0'" />
    </x-ui.dropdown-menu.trigger>

    <x-ui.dropdown-menu.content align="end" :side-offset="12" class="w-65 p-3">
        <div class="px-3 py-2">
            <span class="block text-sm font-medium text-gray-800 dark:text-white/90">{{ $currentUser->name }}</span>
            <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{{ $currentUser->email }}</span>
            <div class="mt-2 flex flex-wrap gap-1.5">
                <x-ui.badge variant="light" color="primary" size="sm">{{ $currentUser->role->role_name }}</x-ui.badge>
                <x-ui.badge variant="light" color="gray" size="sm">{{ $currentUser->branch?->branch_name ?? 'Semua cabang' }}</x-ui.badge>
            </div>
        </div>

        <x-ui.dropdown-menu.separator />

        <x-ui.dropdown-menu.item to="{{ route('dashboard') }}">
            <x-svg.user-circle class="size-5" />
            Dashboard
        </x-ui.dropdown-menu.item>

        <x-ui.dropdown-menu.separator />

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
        <x-ui.dropdown-menu.item variant="destructive" x-on:click.capture="document.getElementById('logout-form').submit()">
            <x-svg.log-out />
            Keluar
        </x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
@endauth
