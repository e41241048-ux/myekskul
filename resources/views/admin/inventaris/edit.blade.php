@extends('admin.partials.app')
@section('title', 'Edit Inventaris')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Inventaris" />

    <div class="space-y-6">
        <x-common.component-card title="Form Edit Inventaris">
            <form method="POST" action="{{ route('admininventaris.update') }}" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="id" value="{{ $inventaris->id }}" />

                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama
                    </label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $inventaris->nama) }}" placeholder="Contoh: Kursi"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('nama')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="merk" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Merk
                    </label>
                    <input id="merk" name="merk" type="text" value="{{ old('merk', $inventaris->merk) }}" placeholder="Contoh: Olympic"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('merk')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah
                    </label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $inventaris->jumlah) }}" placeholder="Contoh: 10"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kondisi" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kondisi
                    </label>
                    <input id="kondisi" name="kondisi" type="text" value="{{ old('kondisi', $inventaris->kondisi) }}" placeholder="Contoh: Baik"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('kondisi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" size="sm" variant="primary">Update</x-ui.button>

                    <a href="{{ route('admininventaris') }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
