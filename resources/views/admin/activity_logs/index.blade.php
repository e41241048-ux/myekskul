@extends('admin.partials.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="History Aktivitas" />

    @php
        $getActionClasses = function ($action) {
            $baseClasses = 'rounded-full px-2 py-0.5 text-theme-xs font-medium';

            return match ($action) {
                'created' => $baseClasses .
                    ' bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500',
                'updated' => $baseClasses .
                    ' bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-orange-400',
                'deleted' => $baseClasses .
                    ' bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
                default => $baseClasses . ' bg-gray-50 text-gray-600 dark:bg-gray-500/15 dark:text-gray-400',
            };
        };

        $getActionLabel = function ($action) {
            return match ($action) {
                'created' => 'Tambah',
                'updated' => 'Update',
                'deleted' => 'Hapus',
                default => ucfirst((string) $action),
            };
        };

        $getModuleLabel = function ($subjectType) {
            $subjectType = (string) $subjectType;

            if (str_contains($subjectType, 'Anggota')) {
                return 'Anggota';
            }
            if (str_contains($subjectType, 'BukuKas')) {
                return 'Buku Kas';
            }

            if ($subjectType === '') {
                return '-';
            }

            $base = class_basename($subjectType);
            $spaced = preg_replace('/(?<!^)[A-Z]/', ' $0', (string) $base);

            return trim((string) $spaced);
        };

        $perPage = (int) request('perPage', 10);
    @endphp

    <div class="space-y-6">
        <x-common.component-card title="Daftar Aktivitas">
            <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">History Aktivitas</h3>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <form method="GET" action="{{ route('adminactivitylogs') }}"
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
                                <select name="action" onchange="this.form.submit()"
                                    class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                                    <option value="">Semua Aksi</option>
                                    <option value="created" @selected(request('action') === 'created')>Tambah</option>
                                    <option value="updated" @selected(request('action') === 'updated')>Update</option>
                                    <option value="deleted" @selected(request('action') === 'deleted')>Hapus</option>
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
                                <select name="module" onchange="this.form.submit()"
                                    class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                                    <option value="">Semua Modul</option>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module }}" @selected(request('module') === $module)>
                                            {{ $getModuleLabel($module) }}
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

                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-400">View</span>
                                <div class="relative">
                                    <select name="perPage" onchange="this.form.submit()"
                                        class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                                        <option value="5" @selected($perPage === 5)>5</option>
                                        <option value="10" @selected($perPage === 10)>10</option>
                                        <option value="25" @selected($perPage === 25)>25</option>
                                        <option value="50" @selected($perPage === 50)>50</option>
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
                            </div>

                            @if (request()->hasAny(['search', 'action', 'module']))
                                <a href="{{ route('adminactivitylogs') }}"
                                    class="inline-flex h-[42px] items-center rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                                    Reset
                                </a>
                            @endif

                            <button type="submit"
                                class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex h-[42px] items-center justify-center rounded-lg px-4 text-sm font-medium text-white transition">
                                Terapkan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="overflow-hidden">
                    <div class="max-w-full px-5 overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-gray-200 border-y dark:border-gray-700">
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        No</th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        Aktivitas</th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        @include('components.common.sortable-column', ['col' => 'subject_type', 'label' => 'Modul'])</th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        @include('components.common.sortable-column', ['col' => 'user_id', 'label' => 'Oleh'])</th>
                                    <th scope="col"
                                        class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                        @include('components.common.sortable-column', ['col' => 'created_at', 'label' => 'Waktu'])</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($logs as $index => $log)
                                    <tr>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $logs->firstItem() + $index }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="text-sm text-gray-800 dark:text-white/90">
                                                {{ $log->description }}
                                            </div>
                                            <div class="mt-1">
                                                <span class="{{ $getActionClasses($log->action) }}">
                                                    {{ $getActionLabel($log->action) }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $getModuleLabel($log->subject_type) }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $log->user?->name ?? ($log->user?->email ?? ($log->user_id ? '#' . $log->user_id : 'Sistem')) }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ optional($log->created_at)->format('d M Y H:i') }}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Belum ada aktivitas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
                    @php
                        $currentPage = $logs->currentPage();
                        $totalPages = $logs->lastPage();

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
                        <a href="{{ $logs->previousPageUrl() ?? '#' }}" aria-label="Previous"
                            @class([
                                'flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5',
                                'opacity-50 cursor-not-allowed pointer-events-none' => $logs->onFirstPage(),
                            ])>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M2.58301 9.99868C2.58272 10.1909 2.65588 10.3833 2.80249 10.53L7.79915 15.5301C8.09194 15.8231 8.56682 15.8233 8.85981 15.5305C9.15281 15.2377 9.15297 14.7629 8.86018 14.4699L5.14009 10.7472L16.6675 10.7472C17.0817 10.7472 17.4175 10.4114 17.4175 9.99715C17.4175 9.58294 17.0817 9.24715 16.6675 9.24715L5.14554 9.24715L8.86017 5.53016C9.15297 5.23717 9.15282 4.7623 8.85983 4.4695C8.56684 4.1767 8.09197 4.17685 7.79917 4.46984L2.84167 9.43049C2.68321 9.568 2.58301 9.77087 2.58301 9.99715C2.58301 9.99766 2.58301 9.99817 2.58301 9.99868Z"
                                    fill="currentColor" />
                            </svg>
                            <span class="hidden sm:inline">Previous</span>
                        </a>

                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-400 sm:hidden">
                            Page {{ $currentPage }} of {{ $totalPages }}
                        </span>

                        <ul class="hidden items-center gap-0.5 sm:flex">
                            @foreach ($displayedPages as $page)
                                <li>
                                    @if ($page === '...')
                                        <span class="flex h-10 w-10 items-center justify-center text-gray-500">...</span>
                                    @else
                                        <a href="{{ $logs->url($page) }}"
                                            @class([
                                                'flex h-10 w-10 items-center justify-center rounded-lg text-theme-sm font-medium',
                                                'bg-blue-500 text-white' => $currentPage === $page,
                                                'text-gray-700 hover:bg-blue-500/[0.08] hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-500' => $currentPage !== $page,
                                            ])>
                                            {{ $page }}
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ $logs->nextPageUrl() ?? '#' }}" aria-label="Next"
                            @class([
                                'flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5',
                                'opacity-50 cursor-not-allowed pointer-events-none' => ! $logs->hasMorePages(),
                            ])>
                            <span class="hidden sm:inline">Next</span>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M17.417 10.0013C17.4173 9.80911 17.3441 9.61673 17.1975 9.47002L12.2009 4.46989C11.9081 4.17691 11.4332 4.17675 11.1402 4.46954C10.8472 4.76233 10.847 5.2372 11.1398 5.53019L14.8599 9.25285H3.3325C2.91829 9.25285 2.5825 9.58863 2.5825 10.0028C2.5825 10.4171 2.91829 10.7528 3.3325 10.7528H14.8545L11.1398 14.4698C10.847 14.7628 10.8472 15.2377 11.1402 15.5305C11.4332 15.8233 11.908 15.8231 12.2008 15.5302L17.1583 10.5695C17.3168 10.432 17.417 10.2291 17.417 10.0028C17.417 10.0023 17.417 10.0018 17.417 10.0013Z"
                                    fill="currentColor" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </x-common.component-card>
    </div>
@endsection
