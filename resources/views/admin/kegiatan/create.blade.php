@extends('admin.partials.app')
@section('title', 'Tambah Kegiatan')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Kegiatan" />

    <div class="space-y-6">
        <x-common.component-card title="Form Kegiatan">
            <form method="POST" action="{{ route('adminkegiatan.store') }}" class="p-6 space-y-5">
                @csrf

                <div>
                    <label for="tanggalmulai" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal mulai
                    </label>
                    <input id="tanggalmulai" name="tanggalmulai" type="date" value="{{ old('tanggalmulai') }}"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('tanggalmulai')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggalselesai" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal selesai
                    </label>
                    <input id="tanggalselesai" name="tanggalselesai" type="date" value="{{ old('tanggalselesai') }}"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('tanggalselesai')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Kegiatan
                    </label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" placeholder="Nama kegiatan"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('nama')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lokasi" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Lokasi
                    </label>
                    <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi') }}" placeholder="Lokasi (opsional)"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('lokasi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keterangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Keterangan
                    </label>
                    <textarea id="keterangan" name="keterangan" rows="4" placeholder="Keterangan (opsional)"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" size="sm" variant="primary">Simpan</x-ui.button>

                    <a href="{{ route('adminkegiatan') }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
