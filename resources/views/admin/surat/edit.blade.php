@extends('admin.partials.app')
@section('title', 'Edit Surat')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Surat" />

    <div class="space-y-6">
        <x-common.component-card title="Form Edit Surat">
            <form method="POST" action="{{ route('adminsurat.update') }}" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}" />
                <input type="hidden" name="id" value="{{ $surat->id }}" />

                <div>
                    <label for="tanggal" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal
                    </label>
                    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', optional($surat->tanggal)->format('Y-m-d')) }}"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('tanggal')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_surat" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        No Surat
                    </label>
                    <input id="no_surat" name="no_surat" type="text" value="{{ old('no_surat', $surat->no_surat) }}" placeholder="13/02/GP.13.079-080/II/2026"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('no_surat')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pihak" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        {{ $type === 'masuk' ? 'Pengirim' : 'Tujuan' }}
                    </label>
                    <input id="pihak" name="{{ $type === 'masuk' ? 'pengirim' : 'tujuan' }}" type="text"
                        value="{{ old($type === 'masuk' ? 'pengirim' : 'tujuan', $type === 'masuk' ? $surat->pengirim : $surat->tujuan) }}" placeholder=""
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error($type === 'masuk' ? 'pengirim' : 'tujuan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="perihal" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Perihal
                    </label>
                    <input id="perihal" name="perihal" type="text" value="{{ old('perihal', $surat->perihal) }}" placeholder=""
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('perihal')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" size="sm" variant="primary">Update</x-ui.button>

                    <a href="{{ route('adminsurat', ['tab' => $type]) }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
