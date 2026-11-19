@extends('layouts.app')
@section('title', 'Input Transaksi - FinGuard')

@section('content')
    <x-common.page-breadcrumb pageTitle="Input Transaksi" />

    <div class="max-w-2xl">
        <x-common.component-card title="Form Input Transaksi" desc="Catat transaksi pemasukan atau pengeluaran baru untuk cabang Anda.">
            <form method="POST" action="{{ route('transactions.store') }}" class="space-y-5">
                @csrf

                <x-ui.field>
                    <x-ui.field.label for="category_id">Kategori <span class="text-error-500">*</span></x-ui.field.label>
                    <select id="category_id" name="category_id" required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- pilih --</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->category_id }}" @selected(old('category_id') == $c->category_id)>
                                {{ $c->name }} ({{ $c->type === 'income' ? 'pemasukan' : 'pengeluaran' }})
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="amount">Nominal (Rp) <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="amount" type="number" name="amount" min="1" step="1" :value="old('amount')" placeholder="Contoh: 1500000" required />
                    @error('amount')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="transaction_date">Tanggal <span class="text-error-500">*</span></x-ui.field.label>
                    <x-ui.input id="transaction_date" type="date" name="transaction_date" :value="old('transaction_date', date('Y-m-d'))" max="{{ date('Y-m-d') }}" required />
                    @error('transaction_date')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <x-ui.field>
                    <x-ui.field.label for="description">Deskripsi (opsional)</x-ui.field.label>
                    <x-ui.input id="description" type="text" name="description" maxlength="255" :value="old('description')" placeholder="Keterangan singkat transaksi..." />
                    @error('description')
                        <x-ui.field.error>{{ $message }}</x-ui.field.error>
                    @enderror
                </x-ui.field>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan Transaksi
                    </x-ui.button>
                    <x-ui.button as="a" href="{{ route('transactions.index') }}" variant="outline">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
