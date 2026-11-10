@extends('layouts.app')
@section('title', 'Tambah Cabang - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Cabang" />

    <div class="max-w-2xl">
        <x-common.component-card title="Form Tambah Cabang" desc="Daftarkan cabang baru beserta batas nominal transaksi yang memerlukan persetujuan.">
            <form method="POST" action="{{ route('branches.store') }}" class="space-y-5">
                @csrf

                <x-ui.field>
                    <x-ui.field.label for="branch_code">Kode cabang (huruf besar/angka, mis. MLG) <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="branch_code" type="text" name="branch_code" :value="old('branch_code')" maxlength="20" placeholder="MLG" required />
                    @error('branch_code')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="branch_name">Nama cabang <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="branch_name" type="text" name="branch_name" :value="old('branch_name')" maxlength="100" placeholder="Cabang Malang" required />
                    @error('branch_name')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="address">Alamat (opsional)</x-ui.field.label>
                    <x-ui.input id="address" type="text" name="address" :value="old('address')" maxlength="255" placeholder="Jl. Soekarno Hatta No. 10" />
                    @error('address')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="threshold">Batas nominal approval (Rp) <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="threshold" type="number" name="threshold" min="1" step="1" :value="old('threshold', 5000000)" required />
                    @error('threshold')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan Cabang
                    </x-ui.button>
                    <x-ui.button as="a" href="{{ route('branches.index') }}" variant="outline">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
