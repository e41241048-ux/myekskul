@extends('admin.partials.app')

@section('content')
	<x-common.page-breadcrumb pageTitle="Detail Kegiatan" />

	<div class="space-y-6">
		<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
			<a href="{{ route('adminkegiatan') }}"
				class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
				Kembali
			</a>

			<a href="{{ route('adminkegiatan.edit', ['id' => $kegiatan->id]) }}"
				class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">
				Edit
			</a>
		</div>

		<x-common.component-card title="Informasi Kegiatan">
			<div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
				<dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
					<div>
						<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Nama</dt>
						<dd class="mt-1 text-sm text-gray-900 dark:text-white/90">{{ $kegiatan->nama }}</dd>
					</div>
					<div>
						<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Lokasi</dt>
						<dd class="mt-1 text-sm text-gray-900 dark:text-white/90">{{ $kegiatan->lokasi ?: '-' }}</dd>
					</div>
					<div>
						<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Mulai</dt>
						<dd class="mt-1 text-sm text-gray-900 dark:text-white/90">
							{{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d-m-Y') : '-' }}
						</dd>
					</div>
					<div>
						<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Selesai</dt>
						<dd class="mt-1 text-sm text-gray-900 dark:text-white/90">
							{{ $kegiatan->tanggalselesai ? $kegiatan->tanggalselesai->format('d-m-Y') : '-' }}
						</dd>
					</div>
					<div class="sm:col-span-2">
						<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Status</dt>
						<dd class="mt-1">
							<span
								class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
								{{ $kegiatan->status_label }}
							</span>
						</dd>
					</div>
				</dl>
			</div>
		</x-common.component-card>

		<x-common.component-card title="Anggota yang Daftar">
			<div x-data="{ deleteId: null, kegiatanId: {{ (int) $kegiatan->id }}, openDeleteModal(id) { this.deleteId = id; this.$dispatch('open-kegiatan-registration-delete-modal'); } }"
				class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
				<div class="px-5 mb-4 sm:px-6">
					<div class="flex items-center justify-between gap-3">
						<h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Daftar Pendaftar</h3>
						<span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700 dark:bg-white/[0.06] dark:text-gray-300">
							Total: {{ ($registrations ?? collect())->count() }}
						</span>
					</div>
					@if (session('success'))
						<div class="mt-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900/40 dark:bg-green-900/20 dark:text-green-200">
							{{ session('success') }}
						</div>
					@endif
					@if (session('error'))
						<div class="mt-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/40 dark:bg-red-900/20 dark:text-red-200">
							{{ session('error') }}
						</div>
					@endif
				</div>

				<div class="overflow-hidden">
					<div class="max-w-full px-5 overflow-x-auto sm:px-6">
						<table class="min-w-full">
							<thead>
								<tr class="border-gray-200 border-y dark:border-gray-700">
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										No</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										NTA</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										Nama</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										Email</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										Waktu Daftar</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										Aksi</th>
								</tr>
							</thead>
							<tbody class="divide-y divide-gray-200 dark:divide-gray-700">
								@forelse (($registrations ?? collect()) as $index => $reg)
									@php
										$email = strtolower(trim((string) optional($reg->user)->email));
										$anggota = $email !== '' ? ($anggotaByEmail[$email] ?? null) : null;
										$nama = $anggota?->full_name ?: (optional($reg->user)->name ?: '-');
										$nta = $anggota?->nta ?: '-';
									@endphp
									<tr>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm font-medium text-gray-900 dark:text-white">
												{{ $index + 1 }}
											</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">{{ $nta }}</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">{{ $nama }}</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">{{ optional($reg->user)->email ?: '-' }}</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">
												{{ $reg->created_at ? $reg->created_at->format('d-m-Y H:i') : '-' }}
											</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<button type="button"
												class="text-gray-700 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-500"
												title="Hapus" @click="openDeleteModal({{ (int) $reg->id }})">
												<svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
														d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
												</svg>
											</button>
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
											Belum ada anggota yang mendaftar kegiatan ini.
										</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>

				@include('admin.partials.modal', [
					'eventName' => 'open-kegiatan-registration-delete-modal',
					'idModel' => 'deleteId',
					'title' => 'Konfirmasi Hapus',
					'message' => 'Yakin ingin menghapus pendaftaran ini?',
					'formAction' => route('adminkegiatan.registration.destroy'),
					'confirmText' => 'Hapus',
					'cancelText' => 'Batal',
					'maxWidthClass' => 'max-w-md',
					'backdropClass' => 'bg-gray-400/30 backdrop-blur-[40px]',
					'hiddenFields' => [
						'kegiatan_id' => 'kegiatanId',
					],
				])
			</div>
		</x-common.component-card>
	</div>
@endsection
