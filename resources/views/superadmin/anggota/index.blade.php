@extends('superadmin.partials.app')
@section('title', 'Data Anggota')
@section('content')
    <div class="no-print">
        <x-common.page-breadcrumb pageTitle="Data Anggota" />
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

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .print-only {
                display: block !important;
            }

            .no-print {
                display: none !important;
            }

            .print-area .overflow-x-auto {
                overflow: visible !important;
            }

            .print-area table {
                width: 100%;
                border-collapse: collapse;
            }

            .print-area th,
            .print-area td {
                font-size: 11px;
                padding: 6px 8px;
            }

            .print-table th,
            .print-table td {
                border: 1px solid #111827;
            }

            .print-table thead th {
                background: #f3f4f6;
            }
        }
    </style>

    <div class="space-y-6">

        <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="no-print flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Daftar Anggota</h3>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <form method="GET" action="{{ route('superadmin.anggota.index') }}"
                        class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <input type="hidden" name="sort" value="{{ $sort }}">
                        <input type="hidden" name="dir" value="{{ $dir }}">
                        <div class="relative">
                            <select name="organisasi_id" onchange="this.form.submit()"
                                class="h-[42px] w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800 xl:w-[260px]">
                                @foreach ($organisasiList as $org)
                                    <option value="{{ $org->id }}" @selected((int) $selectedOrganisasiId === (int) $org->id)>
                                        {{ $org->nama }}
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

                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-400">View</span>
                            <div class="relative">
                                <select name="perPage" onchange="this.form.submit()"
                                    class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                                    @php
                                        $perPage = (int) request('perPage', 10);
                                    @endphp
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
                    </form>

                    <button type="button" onclick="window.print()"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 9V3H18V9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M6 17H4C3.44772 17 3 16.5523 3 16V10C3 9.44772 3.44772 9 4 9H20C20.5523 9 21 9.44772 21 10V16C21 16.5523 20.5523 17 20 17H18"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M8 21H16V15H8V21Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Cetak
                    </button>
                </div>
            </div>

            <div class="print-area">
                <div class="print-only mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Data Anggota</h2>
                    <p class="text-sm text-gray-600">Organisasi: {{ $selectedOrganisasi?->nama ?? '-' }}</p>
                    <p class="text-sm text-gray-600">Dicetak: {{ now()->format('d M Y H:i') }}</p>
                </div>

                <div class="print-only overflow-hidden">
                    <div class="max-w-full px-5 overflow-x-auto">
                        <table class="min-w-full print-table">
                            <thead>
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        No</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        NTA</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        Nama Lengkap</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        Jenis Kelamin</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        Kelas</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        Jabatan</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        Email</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold text-gray-700">
                                        No HP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($anggotaPrint as $index => $item)
                                    <tr>
                                        <td class="px-3 py-2">{{ $index + 1 }}</td>
                                        <td class="px-3 py-2">{{ $item->nta }}</td>
                                        <td class="px-3 py-2">{{ $item->nama_lengkap }}</td>
                                        <td class="px-3 py-2">{{ $item->gender }}</td>
                                        <td class="px-3 py-2">{{ $item->kelas ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $item->jabatan ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $item->email ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $item->no_hp ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-3 py-3 text-center text-sm text-gray-600">
                                            Belum ada data anggota.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @php
                    $queryBase = request()->except(['sort', 'dir', 'page']);
                    $sortLink = function ($column) use ($sort, $dir, $queryBase) {
                        $nextDir = $sort === $column && $dir === 'asc' ? 'desc' : 'asc';
                        return route(
                            'superadmin.anggota.index',
                            array_merge($queryBase, [
                                'sort' => $column,
                                'dir' => $nextDir,
                            ]),
                        );
                    };
                    $sortIndicator = function ($column) use ($sort, $dir) {
                        if ($sort !== $column) {
                            return '';
                        }
                        return $dir === 'asc' ? ' &uarr;' : ' &darr;';
                    };
                @endphp

                <div class="no-print overflow-hidden">
                    <div class="max-w-full px-5 overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-gray-200 border-y dark:border-gray-700">
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        <a href="{{ $sortLink('id') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>No</span>{!! $sortIndicator('id') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        <a href="{{ $sortLink('nta') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>NTA</span>{!! $sortIndicator('nta') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        <a href="{{ $sortLink('nama_lengkap') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>Nama Lengkap</span>{!! $sortIndicator('nama_lengkap') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 capitalize">
                                        <a href="{{ $sortLink('gender') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>Jenis Kelamin</span>{!! $sortIndicator('gender') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        <a href="{{ $sortLink('kelas') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>Kelas</span>{!! $sortIndicator('kelas') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        <a href="{{ $sortLink('jabatan') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>Jabatan</span>{!! $sortIndicator('jabatan') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        <a href="{{ $sortLink('email') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>Email</span>{!! $sortIndicator('email') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        <a href="{{ $sortLink('no_hp') }}"
                                            class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                            <span>No HP</span>{!! $sortIndicator('no_hp') !!}
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @if (is_a($anggota, \Illuminate\Support\Collection::class))
                                    <tr>
                                        <td colspan="9"
                                            class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Belum ada organisasi.
                                        </td>
                                    </tr>
                                @else
                                    @forelse ($anggota as $index => $item)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $anggota->firstItem() + $index }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->nta }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $item->nama_lengkap }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->gender }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $item->kelas ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $item->jabatan ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $item->email ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $item->no_hp ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <a href="{{ route('superadmin.anggota.show', $item->id) }}"
                                                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9"
                                                class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada data anggota.
                                            </td>
                                        </tr>
                                    @endforelse
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if (!is_a($anggota, \Illuminate\Support\Collection::class))
                <div class="no-print px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
                    @php
                        $currentPage = $anggota->currentPage();
                        $totalPages = $anggota->lastPage();

                        $displayedPages = [];
                        for ($i = 1; $i <= $totalPages; $i++) {
                            if ($i === 1 || $i === $totalPages || ($i >= $currentPage - 1 && $i <= $currentPage + 1)) {
                                $displayedPages[] = $i;
                            } elseif (end($displayedPages) !== '...') {
                                $displayedPages[] = '...';
                            }
                        }
                    @endphp

                    <div class="flex items-center justify-between">
                        <a href="{{ $anggota->previousPageUrl() ?? '#' }}" aria-label="Previous"
                            @class([
                                'flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5',
                                'opacity-50 cursor-not-allowed pointer-events-none' => $anggota->onFirstPage(),
                            ])>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M2.58301 9.99868C2.58272 10.1909 2.65588 10.3833 2.80249 10.53L7.79915 15.5301C8.09194 15.8231 8.56682 15.8233 8.85981 15.5305C9.15281 15.2377 9.15297 14.7629 8.86018 14.4699L5.14009 10.7472L16.6675 10.7472C17.0817 10.7472 17.4175 10.4114 17.4175 9.99715C17.4175 9.58294 17.0817 9.24715 16.6675 9.24715L5.14554 9.24715L8.86017 5.53016C9.15297 5.23717 9.15282 4.7623 8.85983 4.4695C8.56684 4.1767 8.09197 4.17685 7.79917 4.46984L2.84167 9.43049C2.68321 9.568 2.58301 9.77087 2.58301 9.99715C2.58301 9.99766 2.58301 9.99817 2.58301 9.99868Z"
                                    fill="currentColor" />
                            </svg>
                            <span class="hidden sm:inline">Previous</span>
                        </a>

                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-400 sm:hidden">Page
                            {{ $currentPage }} of {{ $totalPages }}</span>

                        <ul class="hidden items-center gap-0.5 sm:flex">
                            @foreach ($displayedPages as $page)
                                <li>
                                    @if ($page === '...')
                                        <span class="flex h-10 w-10 items-center justify-center text-gray-500">...</span>
                                    @else
                                        <a href="{{ $anggota->url($page) }}" @class([
                                            'flex h-10 w-10 items-center justify-center rounded-lg text-theme-sm font-medium',
                                            'bg-blue-500 text-white' => $currentPage === $page,
                                            'text-gray-700 hover:bg-blue-500/[0.08] hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-500' =>
                                                $currentPage !== $page,
                                        ])>
                                            {{ $page }}
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ $anggota->nextPageUrl() ?? '#' }}" aria-label="Next" @class([
                            'flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5',
                            'opacity-50 cursor-not-allowed pointer-events-none' =>
                                $currentPage === $totalPages,
                        ])>
                            <span class="hidden sm:inline">Next</span>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M17.4175 9.9986C17.4178 10.1909 17.3446 10.3832 17.198 10.53L12.2013 15.5301C11.9085 15.8231 11.4337 15.8233 11.1407 15.5305C10.8477 15.2377 10.8475 14.7629 11.1403 14.4699L14.8604 10.7472L3.33301 10.7472C2.91879 10.7472 2.58301 10.4114 2.58301 9.99715C2.58301 9.58294 2.91879 9.24715 3.33301 9.24715L14.8549 9.24715L11.1403 5.53016C10.8475 5.23717 10.8477 4.7623 11.1407 4.4695C11.4336 4.1767 11.9085 4.17685 12.2013 4.46984L17.1588 9.43049C17.3173 9.568 17.4175 9.77087 17.4175 9.99715C17.4175 9.99763 17.4175 9.99812 17.4175 9.9986Z"
                                    fill="currentColor" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
