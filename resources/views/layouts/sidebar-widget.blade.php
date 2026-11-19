@auth
<div class="mb-4">
    <div class="mx-auto rounded-2xl border border-gray-200 bg-gray-50 px-4 py-4 text-start dark:border-gray-800 dark:bg-white/3">
        <div class="mb-1 flex items-center gap-2">
            <span class="size-2 rounded-full bg-success-500"></span>
            <h3 class="text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                Sesi Aktif
            </h3>
        </div>
        <p class="text-sm font-semibold text-gray-900 dark:text-white">
            {{ auth()->user()->name }}
        </p>
        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
            Role: <span class="font-medium text-brand-500 dark:text-brand-400">{{ auth()->user()->role->role_name }}</span>
        </p>
        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
            Cabang: {{ auth()->user()->branch?->branch_name ?? 'Semua cabang' }}
        </p>
    </div>
</div>
@endauth
