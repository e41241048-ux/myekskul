@extends('superadmin.partials.app')
@section('title','Edit Organisasi')
@section('content')
	<x-common.page-breadcrumb pageTitle="Edit Organisasi" />

	<div class="space-y-6">
		<x-common.component-card title="Edit Organisasi & Admin">
			<div>
				<form method="POST" action="{{ route('superadmin.organisasi.update', $organisasi) }}" class="space-y-4">
					@csrf
					@method('PUT')

					<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
						<div class="md:col-span-2">
							<label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
								Nama Organisasi<span class="text-error-500">*</span>
							</label>
							<input type="text" name="nama" value="{{ old('nama', $organisasi->nama) }}" placeholder="Contoh: PMR"
								class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
						</div>

						<div>
							<label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama Admin</label>
							<input type="text" name="admin_name" value="{{ old('admin_name', $admin?->name) }}" placeholder="Nama Admin"
								class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
						</div>

						<div>
							<label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email Admin</label>
							<input type="email" name="admin_email" value="{{ old('admin_email', $admin?->email) }}" placeholder="admin@pmr.local"
								class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
						</div>

						<div>
							<label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Password Admin (opsional)</label>
							<input type="password" name="admin_password" placeholder="Kosongkan jika tidak diubah"
								class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
						</div>
					</div>

					<div class="flex flex-wrap items-center justify-end gap-2">
						<button type="submit"
							class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">
							Simpan Perubahan
						</button>
						<a href="{{ route('superadmin.organisasi.index') }}"
							class="rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/[0.03]">
							Kembali
						</a>
					</div>
				</form>
			</div>
		</x-common.component-card>
	</div>
@endsection
