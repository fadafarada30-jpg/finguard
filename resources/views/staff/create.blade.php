@extends('layouts.app')
@section('title', 'Tambah Staf - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Staf" />

    <div class="max-w-2xl">
        <x-common.component-card title="Form Tambah Staf" desc="Akun otomatis berperan sebagai Staf di cabang Anda.">
            <form method="POST" action="{{ route('staff.store') }}" class="space-y-5">
                @csrf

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
                    Akun otomatis berperan Staf di cabang Anda.
                </p>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan Staf
                    </x-ui.button>
                    <x-ui.button as="a" href="{{ route('staff.index') }}" variant="outline">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
