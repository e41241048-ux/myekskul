@extends('superadmin.partials.app')
@section('title', 'Detail Kegiatan')
@section('content')
	<div class="no-print">
		<x-common.page-breadcrumb pageTitle="Detail Kegiatan" />

		<div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
			<a href="{{ route('superadmin.kegiatan.index') }}"
				class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
				Kembali
			</a>

			<button type="button" onclick="window.print()"
				class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
				Cetak / Simpan PDF
			</button>
		</div>

		<div class="space-y-6">
			<x-common.component-card title="Informasi Kegiatan">
				<div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
					<dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
						<div>
							<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Organisasi</dt>
							<dd class="mt-1 text-sm text-gray-900 dark:text-white/90">
								{{ $kegiatan->organisasi?->nama ?? '-' }}
							</dd>
						</div>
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
						<div>
							<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Status</dt>
							<dd class="mt-1">
								<span
									class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
									{{ $kegiatan->status_label }}
								</span>
							</dd>
						</div>
						<div class="sm:col-span-2">
							<dt class="text-sm font-medium text-gray-700 dark:text-gray-300">Keterangan</dt>
							<dd class="mt-1 text-sm text-gray-900 dark:text-white/90 whitespace-pre-line">
								{{ $kegiatan->keterangan ?: '-' }}
							</dd>
						</div>
					</dl>
				</div>
			</x-common.component-card>

			
				<div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
					<div class="px-5 mb-4 sm:px-6">
						<div class="flex items-center justify-between gap-3">
							<h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Daftar Peserta</h3>
							<span
								class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700 dark:bg-white/[0.06] dark:text-gray-300">
								Total: {{ ($registrations ?? collect())->count() }}
							</span>
						</div>
						@if (session('success'))
							<div
								class="mt-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900/40 dark:bg-green-900/20 dark:text-green-200">
								{{ session('success') }}
							</div>
						@endif
						@if (session('error'))
							<div
								class="mt-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/40 dark:bg-red-900/20 dark:text-red-200">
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
									</tr>
								</thead>
								<tbody class="divide-y divide-gray-200 dark:divide-gray-700">
									@forelse (($registrations ?? collect()) as $index => $reg)
										@php
											$email = strtolower(trim((string) optional($reg->user)->email));
											$anggota = $email !== '' ? ($anggotaByEmail[$email] ?? null) : null;
											$nama = $anggota?->nama_lengkap ?: (optional($reg->user)->name ?: '-');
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
												<div class="text-sm text-gray-500 dark:text-gray-400">
													{{ optional($reg->user)->email ?: '-' }}
												</div>
											</td>
											<td class="px-4 py-4 whitespace-nowrap">
												<div class="text-sm text-gray-500 dark:text-gray-400">
													{{ $reg->created_at ? $reg->created_at->format('d-m-Y H:i') : '-' }}
												</div>
											</td>
										</tr>
									@empty
										<tr>
											<td colspan="5"
												class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
												Belum ada peserta yang mendaftar kegiatan ini.
											</td>
										</tr>
									@endforelse
								</tbody>
							</table>
						</div>
					</div>
				</div>
			
		</div>
	</div>

	<style>
		.print-only {
			display: none;
		}

		@media print {
			@page {
				size: A4;
				margin: 12mm;
			}

			body {
				background: #fff !important;
			}

			body * {
				visibility: hidden;
			}

			.print-only,
			.print-only * {
				visibility: visible;
			}

			.print-only {
				display: block !important;
				position: absolute;
				left: 0;
				top: 0;
				width: 100%;
			}

			.no-print {
				display: none !important;
			}

			.print-title {
				font-size: 14px;
				font-weight: 700;
				letter-spacing: 0.03em;
				text-transform: uppercase;
			}

			.print-meta {
				font-size: 12px;
				color: #374151;
			}

			.print-section-title {
				margin: 12px 0 6px;
				font-size: 12px;
				font-weight: 700;
				letter-spacing: 0.03em;
				text-transform: uppercase;
			}

			.print-kv {
				width: 100%;
				border-collapse: collapse;
				margin-top: 6px;
			}

			.print-kv td {
				padding: 4px 0;
				font-size: 12px;
				vertical-align: top;
			}

			.print-kv .k {
				width: 28%;
				font-weight: 600;
			}

			.print-kv .sep {
				width: 12px;
			}

			.print-table {
				width: 100%;
				border-collapse: collapse;
			}

			.print-table th,
			.print-table td {
				border: 1px solid #111827;
				padding: 6px 8px;
				font-size: 11px;
			}

			.print-table thead th {
				background: #f3f4f6;
			}
		}
	</style>

	<div class="print-only">
		<div class="print-title">Detail Kegiatan</div>
		<div class="print-meta">Organisasi: {{ $kegiatan->organisasi?->nama ?? '-' }}</div>
		<div class="print-meta">Kegiatan: {{ $kegiatan->nama }}</div>
		<div class="print-meta">
			Tanggal: {{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d-m-Y') : '-' }} -
			{{ $kegiatan->tanggalselesai ? $kegiatan->tanggalselesai->format('d-m-Y') : '-' }}
		</div>
		<div class="print-meta">Dicetak: {{ now()->format('d M Y H:i') }}</div>

		<table class="print-kv">
			<tr>
				<td class="k">Nama Kegiatan</td>
				<td class="sep">:</td>
				<td>{{ $kegiatan->nama }}</td>
			</tr>
			<tr>
				<td class="k">Lokasi</td>
				<td class="sep">:</td>
				<td>{{ $kegiatan->lokasi ?: '-' }}</td>
			</tr>
			<tr>
				<td class="k">Tanggal Mulai</td>
				<td class="sep">:</td>
				<td>{{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d-m-Y') : '-' }}</td>
			</tr>
			<tr>
				<td class="k">Tanggal Selesai</td>
				<td class="sep">:</td>
				<td>{{ $kegiatan->tanggalselesai ? $kegiatan->tanggalselesai->format('d-m-Y') : '-' }}</td>
			</tr>
			<tr>
				<td class="k">Status</td>
				<td class="sep">:</td>
				<td>{{ $kegiatan->status_label }}</td>
			</tr>
			<tr>
				<td class="k">Keterangan</td>
				<td class="sep">:</td>
				<td style="white-space: pre-line;">{{ $kegiatan->keterangan ?: '-' }}</td>
			</tr>
		</table>

		<div class="print-section-title">
			Daftar Peserta (Total: {{ ($registrations ?? collect())->count() }})
		</div>

		<table class="print-table">
			<thead>
				<tr>
					<th style="width: 40px;">No</th>
					<th style="width: 90px;">NTA</th>
					<th>Nama</th>
					<th>Email</th>
					<th style="width: 120px;">Waktu Daftar</th>
				</tr>
			</thead>
			<tbody>
				@forelse (($registrations ?? collect()) as $index => $reg)
					@php
						$email = strtolower(trim((string) optional($reg->user)->email));
						$anggota = $email !== '' ? ($anggotaByEmail[$email] ?? null) : null;
						$nama = $anggota?->nama_lengkap ?: (optional($reg->user)->name ?: '-');
						$nta = $anggota?->nta ?: '-';
					@endphp
					<tr>
						<td>{{ $index + 1 }}</td>
						<td>{{ $nta }}</td>
						<td>{{ $nama }}</td>
						<td>{{ optional($reg->user)->email ?: '-' }}</td>
						<td>{{ $reg->created_at ? $reg->created_at->format('d-m-Y H:i') : '-' }}</td>
					</tr>
				@empty
					<tr>
						<td colspan="5" style="text-align: center;">Belum ada peserta yang mendaftar kegiatan ini.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>
@endsection
