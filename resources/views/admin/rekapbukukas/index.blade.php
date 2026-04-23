@extends('admin.partials.app')
@section('title', 'rekap buku kas')
@section('content')
    <x-common.page-breadcrumb pageTitle="Rekap Buku Kas" />

    <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Rekap Buku Kas</h3>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form method="GET" action="{{ route('adminrekapbukukas') }}"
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
                            <a href="{{ route('adminrekapbukukas.pdf', ['bulan' => $bulan]) }}" target="_blank"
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
                                            Tanggal</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Keterangan</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Pemasukan</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Pengeluaran</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Saldo</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($rows as $index => $row)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $index + 1 }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $row->tanggal_formatted ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $row->keterangan ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $row->debet_formatted ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $row->kredit_formatted ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $row->saldo_formatted ?? '-' }}</div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6"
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
