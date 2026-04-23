@extends('panels.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Input Daftar Hadir" />

    <div class="space-y-6">
        <div x-data="{
            members: @js($members ?? []),
            daftarHadirId: @js($daftarHadir->id),
            saveUrl: @js(route('admindaftarhadir.hadir.store')),
            itemsPerPage: 10,
            currentPage: 1,
            search: '',
            scannerOpen: false,
            scanMessage: '',
            scanSaving: false,
            stopScanner(close = false) {
                if (this.$refs.scanBlock) {
                    this.$refs.scanBlock.dispatchEvent(new Event('qr-scan-stop'));
                }
                if (close) {
                    this.scannerOpen = false;
                }
            },
            restartScanner() {
                if (this.scannerOpen && this.$refs.scanStart) {
                    this.$refs.scanStart.click();
                }
            },
            confirmOpen: false,
            pendingMember: null,
            pendingNta: '',
            pendingName: '',
            get totalMembers() {
                return this.members.length;
            },
            get totalHadir() {
                return this.members.filter((member) => member.status === 'Hadir').length;
            },
            get totalIzin() {
                return this.members.filter((member) => member.status === 'Izin').length;
            },
            get totalSakit() {
                return this.members.filter((member) => member.status === 'Sakit').length;
            },
            get totalAlfa() {
                return this.members.filter((member) => member.status === 'Alfa').length;
            },
            get filteredMembers() {
                const q = (this.search || '').toLowerCase().trim();
                if (!q) return this.members;
        
                return this.members.filter((s) => {
                    return (
                        String(s.nta || '').toLowerCase().includes(q) ||
                        String(s.full_name).toLowerCase().includes(q) ||
                        String(s.gender).toLowerCase().includes(q)
                    );
                });
            },
            get totalPages() {
                return Math.ceil(this.filteredMembers.length / this.itemsPerPage) || 1;
            },
            get paginatedMembers() {
                const start = (this.currentPage - 1) * this.itemsPerPage;
                const end = start + this.itemsPerPage;
                return this.filteredMembers.slice(start, end);
            },
            get displayedPages() {
                const range = [];
                for (let i = 1; i <= this.totalPages; i++) {
                    if (
                        i === 1 ||
                        i === this.totalPages ||
                        (i >= this.currentPage - 1 && i <= this.currentPage + 1)
                    ) {
                        range.push(i);
                    } else if (range[range.length - 1] !== '...') {
                        range.push('...');
                    }
                }
                return range;
            },
            prevPage() {
                if (this.currentPage > 1) {
                    this.currentPage--;
                }
            },
            nextPage() {
                if (this.currentPage < this.totalPages) {
                    this.currentPage++;
                }
            },
            goToPage(page) {
                if (typeof page === 'number' && page >= 1 && page <= this.totalPages) {
                    this.currentPage = page;
                }
            },
            applyQrScan(rawText) {
                if (this.confirmOpen) {
                    return;
                }

                const value = String(rawText || '').trim();
                if (!value) {
                    this.scanMessage = 'QR tidak terbaca.';
                    return;
                }

                const normalized = value.toLowerCase();
                const target = this.members.find((member) => {
                    return String(member.nta || '').trim().toLowerCase() === normalized;
                });

                if (!target) {
                    this.scanMessage = `NTA ${value} tidak ditemukan.`;
                    return;
                }

                if (target.status && String(target.status).trim() !== '') {
                    this.scanMessage = `Status sudah ${target.status}: ${target.full_name || value}`;
                    return;
                }

                this.pendingMember = target;
                this.pendingNta = String(target.nta || value);
                this.pendingName = String(target.full_name || value);
                this.confirmOpen = true;
                this.scanMessage = '';

                this.stopScanner();
            },
            confirmScan() {
                if (!this.pendingMember) {
                    this.confirmOpen = false;
                    return;
                }

                const member = this.pendingMember;
                const memberName = this.pendingName;
                const previousStatus = member.status;

                member.status = 'Hadir';
                this.scanSaving = true;
                this.scanMessage = 'Menyimpan absensi...';
                this.confirmOpen = false;
                this.stopScanner();
                this.pendingMember = null;
                this.pendingNta = '';
                this.pendingName = '';

                this.saveAttendance(member)
                    .then(() => {
                        this.scanMessage = `Hadir tersimpan: ${memberName}`;
                    })
                    .catch(() => {
                        member.status = previousStatus || null;
                        this.scanMessage = 'Gagal menyimpan absensi. Coba lagi.';
                    })
                    .finally(() => {
                        this.scanSaving = false;
                        this.restartScanner();
                    });
            },
            cancelScan() {
                this.confirmOpen = false;
                this.pendingMember = null;
                this.pendingNta = '';
                this.pendingName = '';
                this.scanMessage = 'Scan dibatalkan.';
                this.stopScanner();
                this.restartScanner();
            },
            saveAttendance(member) {
                if (!member) {
                    return Promise.reject(new Error('Member kosong'));
                }

                const payload = {
                    daftar_hadir_id: this.daftarHadirId,
                    attendances_json: JSON.stringify([
                        {
                            id: member.id,
                            nta: member.nta,
                            full_name: member.full_name,
                            gender: member.gender,
                            email: member.email,
                            status: member.status,
                        },
                    ]),
                };

                return window.axios.post(this.saveUrl, payload);
            },
        }" @qr-scan-result.window="applyQrScan($event.detail.text)">
            @php
                $sort = $sort ?? request('sort', 'id');
                $dir = $dir ?? request('dir', 'asc');
            @endphp
            <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <!-- Header -->
                <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Input Kehadiran</h3>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div>
                            <div class="relative">
                                <button type="button" class="absolute -translate-y-1/2 left-4 top-1/2">
                                    <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20"
                                        viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.238 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
                                            fill="" />
                                    </svg>
                                </button>
                                <input type="text" placeholder="NTA/Nama/Jenis kelamin" x-model.debounce.300ms="search"
                                    @input="currentPage = 1"
                                    class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-[42px] pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[300px]" />
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-400">View</span>
                            <div class="relative">
                                <select x-model.number="itemsPerPage" @change="currentPage = 1"
                                    class="h-[42px] appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                                    <option value="5">5</option>
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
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

                        <button type="button"
                            @click="scannerOpen = !scannerOpen; if (!scannerOpen) { stopScanner(); }"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                            <span x-text="scannerOpen ? 'Tutup Scan' : 'Scan QR'"></span>
                        </button>
                    </div>
                </div>

                <div class="px-5 pb-4 sm:px-6">
                    <div x-show="scannerOpen" x-cloak
                        class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900/40"
                        data-qr-scan x-ref="scanBlock">
                        <div class="flex flex-col gap-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Scanner QR Absensi</h4>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Arahkan kamera ke QR NTA anggota untuk menandai hadir.</p>
                                </div>
                                <span
                                    class="inline-flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <span data-qr-scan-status>Scanner siap.</span>
                                </span>
                            </div>

                            <div class="grid gap-4 lg:grid-cols-[1.2fr_1fr]">
                                <div
                                    class="relative aspect-video overflow-hidden rounded-2xl border border-gray-200 bg-gray-100 dark:border-gray-800 dark:bg-gray-900">
                                    <video data-qr-scan-video playsinline class="h-full w-full object-cover"></video>
                                    <div class="pointer-events-none absolute inset-0">
                                        <div class="absolute inset-6 rounded-xl border border-white/60"></div>
                                        <div class="absolute left-1/2 top-1/2 h-24 w-24 -translate-x-1/2 -translate-y-1/2 rounded-lg border border-white/60"></div>
                                        <div class="absolute inset-x-8 top-1/2 h-px bg-emerald-400/70"></div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-4">
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" data-qr-scan-start x-ref="scanStart"
                                            class="inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                                            Mulai Scan
                                        </button>
                                        <button type="button" data-qr-scan-stop x-ref="scanStop" disabled
                                            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-60 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                                            Hentikan
                                        </button>
                                    </div>

                                    <div x-show="scanMessage"
                                        class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-medium text-blue-700 dark:border-blue-900/40 dark:bg-blue-950/30 dark:text-blue-200"
                                        x-text="scanMessage"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div x-show="confirmOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
                    <div class="absolute inset-0 bg-black/40" @click="cancelScan()"></div>
                    <div class="relative z-10 w-full max-w-md rounded-2xl bg-white p-6 shadow-lg dark:bg-gray-900">
                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Konfirmasi Absensi</h4>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Tandai hadir untuk <span class="font-semibold" x-text="pendingName"></span>
                            <span class="text-gray-500 dark:text-gray-500" x-text="pendingNta ? '(' + pendingNta + ')' : ''"></span>?
                        </p>
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" @click="cancelScan()"
                                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                                Batal
                            </button>
                            <button type="button" @click="confirmScan()"
                                class="rounded-lg inline-flex items-center gap-2 bg-blue-500 px-4 py-2 text-sm text-white hover:bg-blue-600">
                                Konfirmasi
                            </button>
                        </div>
                    </div>
                </div>

                <div class="px-5 pb-4 sm:px-6">
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">

                        <div
                            class="rounded-xl border border-gray-200 bg-white px-3 py-3 sm:px-4 sm:py-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Hadir</div>
                            <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="totalHadir"></div>
                        </div>

                        <div
                            class="rounded-xl border border-gray-200 bg-white px-3 py-3 sm:px-4 sm:py-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Izin</div>
                            <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="totalIzin"></div>
                        </div>

                        <div
                            class="rounded-xl border border-gray-200 bg-white px-3 py-3 sm:px-4 sm:py-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Sakit</div>
                            <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="totalSakit"></div>
                        </div>

                        <div
                            class="rounded-xl border border-gray-200 bg-white px-3 py-3 sm:px-4 sm:py-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Alfa</div>
                            <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="totalAlfa"></div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admindaftarhadir.hadir.store') }}">
                    @csrf
                    <input type="hidden" name="daftar_hadir_id" value="{{ $daftarHadir->id }}" />
                    <input type="hidden" name="attendances_json" :value="JSON.stringify(members)" />

                    <!-- Table -->
                    <div class="overflow-hidden">
                        <div class="max-w-full px-5 overflow-x-auto">
                            @php
                                $queryBase = request()->except(['sort', 'dir', 'page']);
                                $sortLink = function ($column) use ($sort, $dir, $queryBase, $daftarHadir) {
                                    $nextDir = $sort === $column && $dir === 'asc' ? 'desc' : 'asc';
                                    return route('admindaftarhadir.detail', array_merge($queryBase, ['id' => $daftarHadir->id, 'sort' => $column, 'dir' => $nextDir]));
                                };
                                $sortIndicator = function ($column) use ($sort, $dir) {
                                    $activeUp = ($sort === $column && $dir === 'asc');
                                    $activeDown = ($sort === $column && $dir === 'desc');
                                    $upClass = $activeUp ? 'text-gray-600 dark:text-white' : 'text-gray-300 dark:text-gray-500';
                                    $downClass = $activeDown ? 'text-gray-600 dark:text-white' : 'text-gray-300 dark:text-gray-500';

                                    $iconUp = '<svg class="h-3 w-3 '.$upClass.'" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 15L12 9L18 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                                    $iconDown = '<svg class="h-3 w-3 '.$downClass.'" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

                                    return ' <span class="inline-flex flex-col items-center leading-none" style="line-height:0.6">'. $iconUp . $iconDown .'</span>';
                                };
                            @endphp
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-gray-200 border-y dark:border-gray-700">
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            <a href="{{ $sortLink('id') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                <span>No</span>{!! $sortIndicator('id') !!}
                                            </a>
                                        </th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            <a href="{{ $sortLink('nta') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                <span>NTA</span>{!! $sortIndicator('nta') !!}
                                            </a>
                                        </th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            <a href="{{ $sortLink('full_name') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                <span>Nama Lengkap</span>{!! $sortIndicator('full_name') !!}
                                            </a>
                                        </th>
                                        <th scope="col"
                                            class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 capitalize">
                                            <a href="{{ $sortLink('gender') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                <span>Jenis Kelamin</span>{!! $sortIndicator('gender') !!}
                                            </a>
                                        </th>
                                        <th scope="col"
                                            class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                            <a href="{{ $sortLink('status') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                <span>Keterangan</span>{!! $sortIndicator('status') !!}
                                            </a>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="(member, index) in paginatedMembers" :key="member.id">
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white"
                                                    x-text="(currentPage - 1) * itemsPerPage + index + 1"></div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="member.nta || '-'"></div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="member.full_name"></div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400"
                                                    x-text="member.gender"></div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="relative z-20 inline-block w-[160px]">
                                                    <select x-model="member.status"
                                                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-[160px] appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                                                        <option value=""
                                                            class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">-
                                                        </option>
                                                        <option value="Hadir"
                                                            class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Hadir
                                                        </option>
                                                        <option value="Izin"
                                                            class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Izin
                                                        </option>
                                                        <option value="Sakit"
                                                            class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Sakit
                                                        </option>
                                                        <option value="Alfa"
                                                            class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Alfa
                                                        </option>
                                                    </select>
                                                    <span
                                                        class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                                        <svg class="stroke-current" width="20" height="20"
                                                            viewBox="0 0 20 20" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396"
                                                                stroke="" stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </svg>
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
                        <div class="flex items-center justify-between">
                            <button @click="prevPage" :disabled="currentPage === 1"
                                :class="currentPage === 1 ? 'opacity-50 cursor-not-allowed' : ''"
                                class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M2.58301 9.99868C2.58272 10.1909 2.65588 10.3833 2.80249 10.53L7.79915 15.5301C8.09194 15.8231 8.56682 15.8233 8.85981 15.5305C9.15281 15.2377 9.15297 14.7629 8.86018 14.4699L5.14009 10.7472L16.6675 10.7472C17.0817 10.7472 17.4175 10.4114 17.4175 9.99715C17.4175 9.58294 17.0817 9.24715 16.6675 9.24715L5.14554 9.24715L8.86017 5.53016C9.15297 5.23717 9.15282 4.7623 8.85983 4.4695C8.56684 4.1767 8.09197 4.17685 7.79917 4.46984L2.84167 9.43049C2.68321 9.568 2.58301 9.77087 2.58301 9.99715C2.58301 9.99766 2.58301 9.99817 2.58301 9.99868Z"
                                        fill="currentColor" />
                                </svg>
                                <span class="hidden sm:inline">Previous</span>
                            </button>

                            <span class="block text-sm font-medium text-gray-700 dark:text-gray-400 sm:hidden">
                                Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span>
                            </span>

                            <ul class="hidden items-center gap-0.5 sm:flex">
                                <template x-for="page in displayedPages" :key="page">
                                    <li>
                                        <button x-show="page !== '...'" @click="goToPage(page)"
                                            :class="currentPage === page ? 'bg-blue-500 text-white' :
                                                'text-gray-700 hover:bg-blue-500/[0.08] hover:text-blue-500 dark:text-gray-400 dark:hover:text-blue-500'"
                                            class="flex h-10 w-10 items-center justify-center rounded-lg text-theme-sm font-medium"
                                            x-text="page"></button>
                                        <span x-show="page === '...'"
                                            class="flex h-10 w-10 items-center justify-center text-gray-500">...</span>
                                    </li>
                                </template>
                            </ul>

                            <button @click="nextPage" :disabled="currentPage === totalPages"
                                :class="currentPage === totalPages ? 'opacity-50 cursor-not-allowed' : ''"
                                class="flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 sm:px-3.5">
                                <span class="hidden sm:inline">Next</span>
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M17.4175 9.9986C17.4178 10.1909 17.3446 10.3832 17.198 10.53L12.2013 15.5301C11.9085 15.8231 11.4337 15.8233 11.1407 15.5305C10.8477 15.2377 10.8475 14.7629 11.1403 14.4699L14.8604 10.7472L3.33301 10.7472C2.91879 10.7472 2.58301 10.4114 2.58301 9.99715C2.58301 9.58294 2.91879 9.24715 3.33301 9.24715L14.8549 9.24715L11.1403 5.53016C10.8475 5.23717 10.8477 4.7623 11.1407 4.4695C11.4336 4.1767 11.9085 4.17685 12.2013 4.46984L17.1588 9.43049C17.3173 9.568 17.4175 9.77087 17.4175 9.99715C17.4175 9.99763 17.4175 9.99812 17.4175 9.9986Z"
                                        fill="currentColor" />
                                </svg>
                            </button>
                        </div>
                    </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <x-ui.button type="submit" size="sm" variant="primary">Simpan</x-ui.button>

                    <a href="{{ url('/admin/daftarhadir') }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Kembali
                    </a>
                </div>
            </div>
            </form>
        </div>
    </div>
    </div>
@endsection
