@extends('panels.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Iuran Anggota" />

    @php
        $isUserPanel = request()->is('users/*');
        $routeIndex = $isUserPanel ? 'users.kelola.iurananggota' : 'adminiurananggota';
        $routeStore = $isUserPanel ? 'users.kelola.iurananggota.store' : 'adminiurananggota.store';
    @endphp

    <div class="space-y-6">
        <x-common.component-card title="Form Iuran Anggota">
            <form method="POST" action="{{ route($routeStore) }}" class="p-6 space-y-5">
                @csrf

                <div>
                    <label for="tanggal" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal
                    </label>
                    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal') }}"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('tanggal')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nominal" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nominal
                    </label>
                    <input id="nominal" name="nominal" type="number" min="0" step="0.01" value="{{ old('nominal') }}" placeholder="10000"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('nominal')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keterangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Keterangan
                    </label>
                    <input id="keterangan" name="keterangan" type="text" value="{{ old('keterangan') }}" placeholder="Opsional"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" size="sm" variant="primary">Simpan</x-ui.button>

                    <a href="{{ route($routeIndex) }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
