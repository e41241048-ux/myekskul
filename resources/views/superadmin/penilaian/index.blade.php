@extends('superadmin.partials.app')
@section('title', 'Rekap Nilai')
@section('content')
	<x-common.page-breadcrumb pageTitle="Rekap Nilai" />

	<div class="space-y-6">
		<div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
			<div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
				<div>
					<h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Rekap Nilai</h3>
				</div>

					<div class="flex flex-col gap-3 sm:flex-row sm:items-center">
					<form method="GET" action="{{ route('superadmin.penilaian.index') }}"
						class="flex flex-col gap-3 sm:flex-row sm:items-center">
						<div class="relative">
							<button type="button" class="absolute -translate-y-1/2 left-4 top-1/2">
								<svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20"
									viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path fill-rule="evenodd" clip-rule="evenodd"
										d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.238 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
										fill="" />
								</svg>
							</button>
							<input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
								class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-[42px] pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[260px]" />
						</div>

						<div class="relative">
							<select name="organisasi_id"
								class="h-[42px] w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800 xl:w-[240px]">
								<option value="all" @selected(($organisasiId ?? null) === null)>Semua Organisasi</option>
								@foreach ($organisasiList as $org)
									<option value="{{ $org->id }}" @selected((int) ($organisasiId ?? 0) === (int) $org->id)>
										{{ $org->nama }}
									</option>
								@endforeach
							</select>
							<span
								class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
								<svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20"
									fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke=""
										stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</span>
						</div>

						<div class="relative">
							<select name="semester"
								class="h-[42px] w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800 xl:w-[260px]">
								<option value="">-- Pilih Semester --</option>
								<option value="all" @selected(($semester ?? '') === 'all')>Semua Semester</option>
								@foreach ($semesterOptions as $opt)
									<option value="{{ $opt['id'] }}" @selected(($semester ?? '') === (string) $opt['id'])>
										{{ $opt['label'] }}
									</option>
								@endforeach
							</select>
							<span
								class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
								<svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20"
									fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke=""
										stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</span>
						</div>

						<div class="flex items-center gap-2">
							<span class="text-sm font-medium text-gray-700 dark:text-gray-400">View</span>
							<div class="relative">
								@php $perPage = (int) request('perPage', 10); @endphp
								<select name="perPage" onchange="this.form.submit()"
									class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
									<option value="5" @selected($perPage === 5)>5</option>
									<option value="10" @selected($perPage === 10)>10</option>
									<option value="25" @selected($perPage === 25)>25</option>
									<option value="50" @selected($perPage === 50)>50</option>
									<option value="100" @selected($perPage === 100)>100</option>
								</select>
								<span
									class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
									<svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20"
										fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke=""
											stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
									</svg>
								</span>
							</div>
						</div>

						<button type="submit"
							class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
							Cari
						</button>
					</form>

					@if (($showResult ?? false) === true)
						@php
							$pdfQuery = [
								'organisasi_id' => $organisasiId ?? 'all',
								'semester' => $semester ?? 'all',
							];
						@endphp
						<a href="{{ route('superadmin.penilaian.pdf', $pdfQuery) }}" target="_blank"
							class="bg-green-500 shadow-theme-xs hover:bg-green-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">Cetak PDF</a>
					@endif
				</div>
			</div>

			@if (($showResult ?? false) === true)
				<div class="overflow-hidden">
					<div class="max-w-full px-5 overflow-x-auto sm:px-6">
						<table class="min-w-full">
							<thead>
								<tr class="border-gray-200 border-y dark:border-gray-700">
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										No</th>
									@if ($showOrganisasiColumn)
										<th scope="col"
											class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
											@include('components.common.sortable-column', ['col' => 'organisasi', 'label' => 'Organisasi'])</th>
									@endif
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										@include('components.common.sortable-column', ['col' => 'nta', 'label' => 'NTA'])</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										@include('components.common.sortable-column', ['col' => 'full_name', 'label' => 'Nama'])</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										@include('components.common.sortable-column', ['col' => 'kelas', 'label' => 'Kelas'])</th>
									<th scope="col"
										class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
										@include('components.common.sortable-column', ['col' => 'nilai', 'label' => 'Nilai'])</th>
								</tr>
							</thead>
							<tbody class="divide-y divide-gray-200 dark:divide-gray-700">
								@forelse ($rows as $i => $row)
									<tr>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm font-medium text-gray-900 dark:text-white">
												{{ $i + 1 }}
											</div>
										</td>
										@if ($showOrganisasiColumn)
											<td class="px-4 py-4 whitespace-nowrap">
												<div class="text-sm text-gray-500 dark:text-gray-400">
													{{ $row->organisasi ?? '-' }}
												</div>
											</td>
										@endif
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">
												{{ $row->nta ?? '-' }}
											</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">
												{{ $row->full_name ?? '-' }}
											</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">
												{{ $row->kelas ?? '-' }}
											</div>
										</td>
										<td class="px-4 py-4 whitespace-nowrap">
											<div class="text-sm text-gray-500 dark:text-gray-400">
												{{ $row->nilai ?? '-' }}
											</div>
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="{{ $showOrganisasiColumn ? 6 : 5 }}"
											class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
											Belum ada data.
										</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
			@endif
		</div>
	</div>
@endsection
