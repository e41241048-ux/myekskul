@extends('panels.app')
@section('title', 'Surat Masuk/Keluar')
@section('content')
    <x-common.page-breadcrumb pageTitle="Surat Masuk & Keluar" />

    <div class="space-y-6">
        <div x-data="{
            tab: '{{ $tab }}',
            deleteId: null,
            deleteType: null,
            openDeleteModal(type, id) {
                this.deleteType = type;
                this.deleteId = id;
                this.$dispatch('open-surat-delete-modal');
            }
        }">

            <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-5 sm:px-6 mb-4">
                    <div class="rounded-2xl bg-gray-50 dark:bg-white/[0.03] p-3 flex items-center justify-between gap-4">
                        <div class="inline-flex items-center gap-3">
                            <nav class="inline-flex items-center gap-2 bg-transparent rounded-lg">
                                <a href="{{ route('adminsurat', ['tab' => 'masuk']) }}" @class([
                                    'flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium',
                                    'bg-white text-blue-600 shadow-theme-xs' => $tab === 'masuk',
                                    'text-gray-700 dark:text-gray-300' => $tab !== 'masuk',
                                ])>
                                    <span>Surat Masuk</span>
                                </a>

                                <a href="{{ route('adminsurat', ['tab' => 'keluar']) }}" @class([
                                    'flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium',
                                    'bg-white text-blue-600 shadow-theme-xs' => $tab === 'keluar',
                                    'text-gray-700 dark:text-gray-300' => $tab !== 'keluar',
                                ])>
                                    <span>Surat Keluar</span>
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
                <div x-show="tab === 'masuk'">
                    <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Surat Masuk</h3>
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <form method="GET" action="{{ route('adminsurat') }}"
                                class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <input type="hidden" name="tab" value="masuk" />
                                <div class="relative">
                                    <button type="button" class="absolute -translate-y-1/2 left-4 top-1/2">
                                        <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20"
                                            viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.238 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
                                                fill="" />
                                        </svg>
                                    </button>
                                    <input type="text" name="search_masuk" value="{{ request('search_masuk') }}"
                                        placeholder="Search..."
                                        class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-[42px] pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[300px]" />
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-400">View</span>
                                    <div class="relative">
                                        @php
                                            $perPageMasuk = (int) request('perPage_masuk', 10);
                                        @endphp
                                        <select name="perPage_masuk" onchange="this.form.submit()"
                                            class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                                            <option value="5" @selected($perPageMasuk === 5)>5</option>
                                            <option value="10" @selected($perPageMasuk === 10)>10</option>
                                            <option value="25" @selected($perPageMasuk === 25)>25</option>
                                            <option value="50" @selected($perPageMasuk === 50)>50</option>
                                            <option value="100" @selected($perPageMasuk === 100)>100</option>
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

                            <a href="{{ route('adminsurat.create', ['type' => 'masuk']) }}"
                                class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
                                Tambah
                            </a>
                        </div>
                    </div>

                    <div class="overflow-hidden">
                        <div class="max-w-full px-5 overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-gray-200 border-y dark:border-gray-700">
                                        @php
                                            $currentSort = request('sort', 'id');
                                            $currentDir = strtolower(request('dir', 'desc')) === 'asc' ? 'asc' : 'desc';
                                            $baseParams = request()->except(['page']);
                                            $sortLink = fn($col) => route(
                                                request()->route()->getName(),
                                                array_merge($baseParams, [
                                                    'sort' => $col,
                                                    'dir' =>
                                                        $currentSort === $col
                                                            ? ($currentDir === 'asc'
                                                                ? 'desc'
                                                                : 'asc')
                                                            : 'asc',
                                                ]),
                                            );
                                        @endphp

                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            No</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            @include('components.common.sortable-column', [
                                                'col' => 'tanggal',
                                                'label' => 'Tanggal',
                                            ])</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            @include('components.common.sortable-column', [
                                                'col' => 'no_surat',
                                                'label' => 'No Surat',
                                            ])</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Pengirim</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Perihal</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($suratMasuk as $index => $item)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $suratMasuk->firstItem() + $index }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ optional($item->tanggal)->format('d/m/Y') }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->no_surat }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->pengirim }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->perihal }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('adminsurat.edit', ['type' => 'masuk', 'id' => $item->id]) }}"
                                                        class="text-gray-700 hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-500"
                                                        title="Edit">
                                                        <svg class="fill-current" width="18" height="18"
                                                            viewBox="0 0 18 18" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z"
                                                                fill="currentColor" />
                                                        </svg>
                                                    </a>

                                                    <button type="button"
                                                        class="text-gray-700 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-500"
                                                        title="Hapus"
                                                        @click="openDeleteModal('masuk', {{ $item->id }})">
                                                        <svg class="size-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6"
                                                class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada data surat masuk.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
                        @php
                            $currentPage = $suratMasuk->currentPage();
                            $totalPages = $suratMasuk->lastPage();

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
                            <a href="{{ $suratMasuk->previousPageUrl() ?? '#' }}" aria-label="Previous"
                                @class([
                                    'flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5',
                                    'opacity-50 cursor-not-allowed pointer-events-none' => $suratMasuk->onFirstPage(),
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
                                            <a href="{{ $suratMasuk->url($page) }}" @class([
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

                            <a href="{{ $suratMasuk->nextPageUrl() ?? '#' }}" aria-label="Next"
                                @class([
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
                </div>

                <div x-show="tab === 'keluar'">
                    <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Surat Keluar</h3>
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <form method="GET" action="{{ route('adminsurat') }}"
                                class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <input type="hidden" name="tab" value="keluar" />
                                <div class="relative">
                                    <button type="button" class="absolute -translate-y-1/2 left-4 top-1/2">
                                        <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20"
                                            viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.238 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
                                                fill="" />
                                        </svg>
                                    </button>
                                    <input type="text" name="search_keluar" value="{{ request('search_keluar') }}"
                                        placeholder="Search..."
                                        class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-[42px] pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[300px]" />
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-400">View</span>
                                    <div class="relative">
                                        @php
                                            $perPageKeluar = (int) request('perPage_keluar', 10);
                                        @endphp
                                        <select name="perPage_keluar" onchange="this.form.submit()"
                                            class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                                            <option value="5" @selected($perPageKeluar === 5)>5</option>
                                            <option value="10" @selected($perPageKeluar === 10)>10</option>
                                            <option value="25" @selected($perPageKeluar === 25)>25</option>
                                            <option value="50" @selected($perPageKeluar === 50)>50</option>
                                            <option value="100" @selected($perPageKeluar === 100)>100</option>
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

                            <a href="{{ route('adminsurat.create', ['type' => 'keluar']) }}"
                                class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
                                Tambah
                            </a>
                        </div>
                    </div>

                    <div class="overflow-hidden">
                        <div class="max-w-full px-5 overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    @php
                                        $currentSort = request('sort', 'id');
                                        $currentDir = strtolower(request('dir', 'desc')) === 'asc' ? 'asc' : 'desc';
                                        $baseParams = request()->except(['page']);
                                        $sortLink = fn($col) => route(
                                            request()->route()->getName(),
                                            array_merge($baseParams, [
                                                'sort' => $col,
                                                'dir' =>
                                                    $currentSort === $col
                                                        ? ($currentDir === 'asc'
                                                            ? 'desc'
                                                            : 'asc')
                                                        : 'asc',
                                            ]),
                                        );
                                    @endphp
                                    <tr class="border-gray-200 border-y dark:border-gray-700">
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            No</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            @include('components.common.sortable-column', [
                                                'col' => 'tanggal',
                                                'label' => 'Tanggal',
                                            ])</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            @include('components.common.sortable-column', [
                                                'col' => 'no_surat',
                                                'label' => 'No Surat',
                                            ])</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            @include('components.common.sortable-column', [
                                                'col' => 'tujuan',
                                                'label' => 'Tujuan',
                                            ])</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            @include('components.common.sortable-column', [
                                                'col' => 'perihal',
                                                'label' => 'Perihal',
                                            ])</th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($suratKeluar as $index => $item)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $suratKeluar->firstItem() + $index }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ optional($item->tanggal)->format('d/m/Y') }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $item->no_surat }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->tujuan }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item->perihal }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('adminsurat.edit', ['type' => 'keluar', 'id' => $item->id]) }}"
                                                        class="text-gray-700 hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-500"
                                                        title="Edit">
                                                        <svg class="fill-current" width="18" height="18"
                                                            viewBox="0 0 18 18" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z"
                                                                fill="currentColor" />
                                                        </svg>
                                                    </a>

                                                    <button type="button"
                                                        class="text-gray-700 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-500"
                                                        title="Hapus"
                                                        @click="openDeleteModal('keluar', {{ $item->id }})">
                                                        <svg class="size-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6"
                                                class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                                Belum ada data surat keluar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
                        @php
                            $currentPage = $suratKeluar->currentPage();
                            $totalPages = $suratKeluar->lastPage();

                            $displayedPages = [];
                            for ($i = 1; $i <= $totalPages; $i++) {
                                if (
                                    $i === 1 ||
                                    $i === $totalPages ||
                                    ($i >= $currentPage - 1 && $i <= $currentPage + 1)
                                ) {
                                    $displayedPages[] = $i;
                                } elseif (end($displayedPages) !== '...') {
                                    $displayedPages[] = '...';
                                }
                            }
                        @endphp

                        <div class="flex items-center justify-between">
                            <a href="{{ $suratKeluar->previousPageUrl() ?? '#' }}" aria-label="Previous"
                                @class([
                                    'flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5',
                                    'opacity-50 cursor-not-allowed pointer-events-none' => $suratKeluar->onFirstPage(),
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
                                            <span
                                                class="flex h-10 w-10 items-center justify-center text-gray-500">...</span>
                                        @else
                                            <a href="{{ $suratKeluar->url($page) }}" @class([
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

                            <a href="{{ $suratKeluar->nextPageUrl() ?? '#' }}" aria-label="Next"
                                @class([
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
                </div>

                @include('admin.partials.modal', [
                    'eventName' => 'open-surat-delete-modal',
                    'idModel' => 'deleteId',
                    'title' => 'Konfirmasi Hapus',
                    'message' => 'Yakin ingin menghapus data surat ini?',
                    'formAction' => route('adminsurat.destroy'),
                    'confirmText' => 'Hapus',
                    'cancelText' => 'Batal',
                    'maxWidthClass' => 'max-w-md',
                    'backdropClass' => 'bg-gray-400/30 backdrop-blur-[40px]',
                    'hiddenFields' => [
                        'type' => 'deleteType',
                    ],
                ])
            </div>
        </div>
    </div>
@endsection
