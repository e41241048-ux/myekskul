
@extends('admin.partials.app')
@section('title', 'Edit Peminjaman Kas')

@section('content')
	<x-common.page-breadcrumb pageTitle="Edit Peminjaman Kas" />

	<div class="space-y-6">
		<x-common.component-card title="Form Edit Peminjaman Kas">
			<form method="POST" action="{{ route('adminpeminjamankas.update') }}" class="p-6 space-y-5">
				@csrf
				<input type="hidden" name="id" value="{{ $peminjamanKas->id }}" />

				<div>
					<label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Anggota</label>
					<div class="h-11 flex items-center rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
						{{ $peminjamanKas->anggota?->full_name ?? '-' }}
					</div>
				</div>

				<div>
					<label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nominal</label>
					<div class="h-11 flex items-center rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
						Rp {{ number_format((float) $peminjamanKas->nominal, 0, ',', '.') }}
					</div>
				</div>

				<div>
					<label for="jatuh_tempo" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
						Jatuh Tempo
					</label>
					<input id="jatuh_tempo" name="jatuh_tempo" type="date"
						value="{{ old('jatuh_tempo', optional($peminjamanKas->jatuh_tempo)->format('Y-m-d')) }}"
						class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
					@error('jatuh_tempo')
						<p class="mt-1 text-xs text-red-500">{{ $message }}</p>
					@enderror
				</div>

				<div>
					<label for="tanggal_kembali" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
						Tanggal Bayar (Isi jika sudah bayar)
					</label>
					<input id="tanggal_kembali" name="tanggal_kembali" type="date"
						value="{{ old('tanggal_kembali', optional($peminjamanKas->tanggal_kembali)->format('Y-m-d')) }}"
						class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
					@error('tanggal_kembali')
						<p class="mt-1 text-xs text-red-500">{{ $message }}</p>
					@enderror
					<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
						Jika diisi, sistem akan menambahkan Buku Kas (masuk) dengan keterangan "bayar hutang".
					</p>
				</div>

				<div class="flex flex-col gap-3 sm:flex-row sm:items-center">
					<x-ui.button type="submit" size="sm" variant="primary">Simpan</x-ui.button>

					<a href="{{ route('adminpeminjamankas') }}"
						class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
						Batal
					</a>
				</div>
			</form>
		</x-common.component-card>
	</div>
@endsection
