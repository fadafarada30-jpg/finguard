@extends('layouts.app')
@section('title', 'Tambah Admin Cabang - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Admin Cabang" />

    <div class="max-w-2xl">
        <x-common.component-card title="Form Tambah Admin Cabang" desc="Akun yang dibuat otomatis berperan sebagai Admin Cabang pada cabang yang dipilih.">
            <form method="POST" action="{{ route('branch-admins.store') }}" class="space-y-5">
                @csrf

                <x-ui.field>
                    <x-ui.field.label for="branch_id">Cabang <span class="text-error-500">*</span></x-ui.field.label>
                    <select id="branch_id" name="branch_id" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- pilih --</option>
                        @foreach ($branches as $b)
                            <option value="{{ $b->branch_id }}" @selected(old('branch_id') == $b->branch_id)>{{ $b->branch_name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="name">Nama <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="name" type="text" name="name" :value="old('name')" maxlength="100" required />
                    @error('name')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="email">Email <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="email" type="email" name="email" :value="old('email')" maxlength="150" required />
                    @error('email')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="password">Password awal (min. 10 karakter, huruf besar+kecil, angka) <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="password" type="password" name="password" autocomplete="new-password" required />
                    @error('password')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="password_confirmation">Ulangi password <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required />
                </x-ui.field>

                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Akun otomatis berperan Admin Cabang.
                </p>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan Admin Cabang
                    </x-ui.button>
                    <x-ui.button as="a" href="{{ route('branch-admins.index') }}" variant="outline">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
