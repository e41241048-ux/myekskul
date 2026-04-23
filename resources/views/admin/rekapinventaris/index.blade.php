@extends('admin.partials.app')
@section('title', 'Rekap Inventaris')
@section('content')
    <x-common.page-breadcrumb pageTitle="Rekap Inventaris" />

    <div class="space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Rekap Inventaris</h3>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('adminrekapinventaris.pdf') }}" target="_blank"
                        class="bg-green-500 shadow-theme-xs hover:bg-green-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
                        Cetak PDF
                    </a>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="px-5 sm:px-6 mb-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/40">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Jenis Barang</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $totalItem }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/40">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Jumlah Barang</p>
                    <p class="text-2xl font-bold text-brand-500">{{ $totalJumlah }}</p>
                </div>
                @foreach ($byKondisi as $kondisi => $stat)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/40">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                            Kondisi: {{ $kondisi ?: '-' }}
                        </p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stat['jumlah'] }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $stat['count'] }} jenis</p>
                    </div>
                @endforeach
            </div>

            {{-- Table --}}
            <div class="overflow-hidden pb-4">
                <div class="max-w-full px-5 overflow-x-auto sm:px-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-gray-200 border-y dark:border-gray-700">
                                <th scope="col"
                                    class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                    No</th>
                                <th scope="col"
                                    class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                    Nama Barang</th>
                                <th scope="col"
                                    class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                    Merk</th>
                                <th scope="col"
                                    class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                    Jumlah</th>
                                <th scope="col"
                                    class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                    Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($inventaris as $i => $item)
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $i + 1 }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-800 dark:text-white/80 font-medium">{{ $item->nama ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->merk ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->jumlah }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @php
                                            $k = strtolower((string) ($item->kondisi ?? ''));
                                            $badge = match(true) {
                                                str_contains($k, 'baik')   => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                                str_contains($k, 'rusak')  => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                                str_contains($k, 'sedang') => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
                                                default                    => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">
                                            {{ $item->kondisi ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Belum ada data inventaris.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($inventaris->count() > 0)
                            <tfoot>
                                <tr class="border-t-2 border-gray-300 dark:border-gray-600">
                                    <td colspan="3"
                                        class="px-4 py-3 text-sm font-semibold text-gray-700 dark:text-white/80 text-right">
                                        Total
                                    </td>
                                    <td class="px-4 py-3 text-sm font-bold text-gray-900 dark:text-white">
                                        {{ $totalJumlah }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
