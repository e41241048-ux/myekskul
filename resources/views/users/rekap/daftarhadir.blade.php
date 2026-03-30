@extends('users.partials.app')

@php use Illuminate\Support\Carbon; @endphp
@section('content')
    {{-- <div class="rounded-3xl overflow-hidden mb-6 bg-gradient-to-r from-[#3B82F6] to-[#1E40AF] text-white shadow-lg">
        <div class="px-4 py-4 sm:px-8 sm:py-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-3xl font-extrabold">Rekap Daftar Hadir</h1>
                <p class="mt-1 text-xs sm:text-sm opacity-90">Riwayat presensi dan kehadiran Anda pada setiap pertemuan.</p>
            </div>
            <div class="hidden sm:flex items-center gap-4">
                <svg class="h-12 w-12 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="5" width="18" height="14" rx="2" fill="rgba(255,255,255,0.08)" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11l-3 3-2-2" transform="translate(0,0)" stroke="white" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v2M16 3v2" stroke="white" />
                </svg>
            </div>
        </div>
    </div> --}}

    <!-- Filter Bulan (moved into card) -->

    <div class="rounded-3xl border border-gray-200 bg-white p-6 lg:p-8 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <div class="text-sm font-semibold text-gray-700 dark:text-gray-300">Filter</div>
            <div class="flex items-center gap-3">
                <form action="{{ route('users.rekap.daftarhadir') }}" method="GET" class="inline-block">
                    <label for="bulan" class="sr-only">Pilih Bulan</label>
                    <select name="bulan" id="bulan" onchange="this.form.submit()" class="rounded-lg border border-gray-200 bg-white py-2 px-3 text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-brand-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                        <option value="all" {{ (!empty($showAll)) ? 'selected' : '' }}>Tampilkan Semua</option>
                        @if(!$bulanOptions->isEmpty())
                            @foreach($bulanOptions as $bulan)
                                <option value="{{ $bulan }}" {{ ($selectedBulan == $bulan) ? 'selected' : '' }}>
                                    {{ Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </form>
                <a href="{{ route('users.dashboard.index') }}" class="text-sm rounded-lg px-3 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">Kembali</a>
            </div>
        </div>

        @if (!empty($attendedList) && $attendedList->count())
            @php
                $groupedByMonth = $attendedList->groupBy(function($item) {
                    return Carbon::parse($item->tanggal)->translatedFormat('F Y');
                });
            @endphp
            <div class="space-y-10">
                @foreach($groupedByMonth as $month => $items)
                    <div class="relative">
                        <div class="flex items-center" aria-hidden="true">
                            <div class="h-px flex-grow bg-gray-200 dark:bg-gray-700"></div>
                            <h4 class="shrink-0 px-4 text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ $month }}</h4>
                            <div class="h-px flex-grow bg-gray-200 dark:bg-gray-700"></div>
                        </div>
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach($items as $item)
                                @php
                                    $status = $item->status ?? 'Belum Diisi';
                                    $iconBg = 'bg-gray-50 dark:bg-gray-500/10';
                                    $iconColor = 'text-gray-500 dark:text-gray-400';
                                    $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'; // question mark circle
                                    $badgeColor = 'bg-gray-100 text-gray-600 ring-gray-500/10 dark:bg-gray-700 dark:text-gray-300 dark:ring-gray-600';

                                    switch ($item->status) {
                                        case 'Hadir':
                                            $iconBg = 'bg-brand-50 dark:bg-brand-500/10';
                                            $iconColor = 'text-brand-600 dark:text-brand-400';
                                            $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'; // check circle
                                            $badgeColor = 'bg-brand-50 text-brand-700 ring-brand-600/20 dark:bg-brand-500/10 dark:text-brand-400 dark:ring-brand-500/20';
                                            break;
                                        case 'Sakit':
                                            $iconBg = 'bg-yellow-50 dark:bg-yellow-500/10';
                                            $iconColor = 'text-yellow-600 dark:text-yellow-400';
                                            $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />'; // warning triangle
                                            $badgeColor = 'bg-yellow-50 text-yellow-800 ring-yellow-600/20 dark:bg-yellow-500/10 dark:text-yellow-400 dark:ring-yellow-500/20';
                                            break;
                                        case 'Izin':
                                            $iconBg = 'bg-indigo-50 dark:bg-indigo-500/10';
                                            $iconColor = 'text-indigo-600 dark:text-indigo-400';
                                            $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'; // info circle
                                            $badgeColor = 'bg-indigo-50 text-indigo-700 ring-indigo-700/10 dark:bg-indigo-500/10 dark:text-indigo-400 dark:ring-indigo-500/20';
                                            break;
                                        case 'Alfa':
                                            $iconBg = 'bg-rose-50 dark:bg-rose-500/10';
                                            $iconColor = 'text-rose-600 dark:text-rose-400';
                                            $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />'; // exclamation circle
                                            $badgeColor = 'bg-rose-50 text-rose-700 ring-rose-600/10 dark:bg-rose-500/10 dark:text-rose-400 dark:ring-rose-500/20';
                                            break;
                                    }
                                @endphp
                                <div class="flex items-start gap-4 rounded-2xl border border-gray-100 bg-gray-50/50 p-5 transition-all hover:border-brand-200 hover:shadow-md dark:border-gray-800/80 dark:bg-gray-800/20 dark:hover:border-brand-800">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl shadow-sm {{ $iconBg }}">
                                        <svg class="h-6 w-6 {{ $iconColor }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            {!! $iconPath !!}
                                        </svg>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="font-bold text-gray-800 dark:text-white/90 line-clamp-1" title="{{ $item->kegiatan }}">{{ $item->kegiatan }}</h5>
                                        <p class="mt-1 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                            </svg>
                                            {{ $item->tanggal ? Carbon::parse($item->tanggal)->translatedFormat('d F Y') : '-' }}
                                        </p>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $badgeColor }}">{{ $status }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-gray-300 bg-gray-50 py-12 px-6 text-center dark:border-gray-700 dark:bg-gray-800/50">
                <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                    <svg class="h-7 w-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                @if ($bulanOptions->count())
                    <h3 class="mb-1 text-lg font-bold text-gray-800 dark:text-white/90">Tidak Ada Data Presensi</h3>
                    @if(!empty($showAll))
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada riwayat kehadiran yang ditemukan.</p>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada riwayat kehadiran yang ditemukan untuk bulan <span class="font-semibold">{{ Carbon::createFromFormat('Y-m', $selectedBulan)->translatedFormat('F Y') }}</span>.</p>
                    @endif
                @else
                    <h3 class="mb-1 text-lg font-bold text-gray-800 dark:text-white/90">Belum Ada Presensi</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Riwayat kehadiran Anda akan muncul di sini setelah Anda melakukan presensi.</p>
                @endif
            </div>
        @endif
    </div>
@endsection
