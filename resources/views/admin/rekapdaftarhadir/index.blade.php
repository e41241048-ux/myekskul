@extends('admin.partials.app')
@section('content')
    <x-common.page-breadcrumb pageTitle="Rekap Daftar Hadir" />

    <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Rekap Daftar Hadir</h3>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form method="GET" action="{{ route('adminrekapdaftarhadir') }}"
                            class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <div class="relative">
                                <select name="bulan"
                                    class="h-[42px] w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800 xl:w-[240px]">
                                    <option value="">-- Pilih Bulan --</option>
                                    <option value="all" @selected(($bulan ?? '') === 'all')>Semua Bulan</option>
                                    @foreach ($bulanOptions as $opt)
                                        <option value="{{ $opt }}" @selected(($bulan ?? '') === (string) $opt)>
                                            {{ $opt }}
                                        </option>
                                    @endforeach
                                </select>
                                <span
                                    class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                    <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </div>

                            <button type="submit"
                                class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
                                Cari
                            </button>
                        </form>
                        @if (($showResult ?? false) === true)
                            <a href="{{ route('adminrekapdaftarhadir.pdf', ['bulan' => $bulan]) }}" target="_blank"
                                class="bg-green-500 shadow-theme-xs hover:bg-green-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
                                Cetak PDF
                            </a>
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
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            NTA</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Nama Lengkap</th>
                                        <th scope="col"
                                            class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 capitalize">
                                            Jenis Kelamin</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Email</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Total</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Hadir</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Izin</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Sakit</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Alfa</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Belum Diisi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($anggotaRows as $index => $anggota)
                                        @php
                                            $stat = $rekapByMember->get((int) $anggota->id);
                                            $total = (int) ($stat->total ?? 0);
                                            $hadir = (int) ($stat->hadir ?? 0);
                                            $izin = (int) ($stat->izin ?? 0);
                                            $sakit = (int) ($stat->sakit ?? 0);
                                            $alfa = (int) ($stat->alfa ?? 0);
                                            $belum = (int) ($stat->belum_diisi ?? 0);
                                        @endphp
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $index + 1 }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $anggota->nta ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $anggota->full_name ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $anggota->gender ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $anggota->email ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $total }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $hadir }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $izin }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $sakit }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $alfa }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $belum }}</div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11"
                                                class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada data anggota.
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
