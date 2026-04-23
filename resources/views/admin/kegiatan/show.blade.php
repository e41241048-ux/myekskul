@extends('panels.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Detail Kegiatan" />

    <div class="space-y-6">

        <div x-data="{
            registrations: @js($registeredMembers ?? []),
            deleteId: null,
            kegiatanId: {{ (int) $kegiatan->id }},
            saveUrl: @js(route('adminkegiatan.attendance.store')),
            search: '',
            itemsPerPage: 10,
            currentPage: 1,
            scannerOpen: false,
            scanMessage: '',
            scanSaving: false,
            confirmOpen: false,
            pendingRegistration: null,
            pendingNta: '',
            pendingName: '',
            get totalDaftar() {
                return this.registrations.length;
            },
            get totalHadir() {
                return this.registrations.filter((reg) => String(reg.status || '').trim().toLowerCase() === 'hadir').length;
            },
            get totalTidakHadir() {
                return Math.max(0, this.totalDaftar - this.totalHadir);
            },
            get filteredRegistrations() {
                const q = (this.search || '').toLowerCase().trim();
                if (!q) return this.registrations;
                return this.registrations.filter((reg) => {
                    return (
                        String(reg.nta || '').toLowerCase().includes(q) ||
                        String(reg.full_name || '').toLowerCase().includes(q) ||
                        String(reg.email || '').toLowerCase().includes(q)
                    );
                });
            },
            get totalPages() {
                return Math.ceil(this.filteredRegistrations.length / this.itemsPerPage) || 1;
            },
            get paginatedRegistrations() {
                const start = (this.currentPage - 1) * this.itemsPerPage;
                const end = start + this.itemsPerPage;
                return this.filteredRegistrations.slice(start, end);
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
            openDeleteModal(id) {
                this.deleteId = id;
                this.$dispatch('open-kegiatan-registration-delete-modal');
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
                const target = this.registrations.find((reg) => {
                    return String(reg.nta || '').trim().toLowerCase() === normalized;
                });
        
                if (!target) {
                    this.scanMessage = `NTA ${value} tidak ditemukan.`;
                    return;
                }
        
                if (String(target.status || '').trim().toLowerCase() === 'hadir') {
                    this.scanMessage = `Status sudah Hadir: ${target.full_name || value}`;
                    return;
                }
        
                this.pendingRegistration = target;
                this.pendingNta = String(target.nta || value);
                this.pendingName = String(target.full_name || value);
                this.confirmOpen = true;
                this.scanMessage = '';
        
                this.stopScanner();
            },
            confirmScan() {
                if (!this.pendingRegistration) {
                    this.confirmOpen = false;
                    return;
                }
        
                const registration = this.pendingRegistration;
                const memberName = this.pendingName;
                const previousStatus = registration.status;
        
                registration.status = 'Hadir';
                this.scanSaving = true;
                this.scanMessage = 'Menyimpan kehadiran...';
                this.confirmOpen = false;
                this.stopScanner();
                this.pendingRegistration = null;
                this.pendingNta = '';
                this.pendingName = '';
        
                this.saveAttendance(registration, 'Hadir')
                    .then(() => {
                        registration.attended_at = new Date().toLocaleString('id-ID', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit',
                            hour: '2-digit',
                            minute: '2-digit',
                        });
                        this.scanMessage = `Hadir tersimpan: ${memberName}`;
                    })
                    .catch(() => {
                        registration.status = previousStatus || null;
                        this.scanMessage = 'Gagal menyimpan kehadiran. Coba lagi.';
                    })
                    .finally(() => {
                        this.scanSaving = false;
                        this.restartScanner();
                    });
            },
            cancelScan() {
                this.confirmOpen = false;
                this.pendingRegistration = null;
                this.pendingNta = '';
                this.pendingName = '';
                this.scanMessage = 'Scan dibatalkan.';
                this.stopScanner();
                this.restartScanner();
            },
            changeStatus(registration) {
                if (!registration) {
                    return;
                }
        
                const nextStatus = String(registration.status || '').trim() === 'Hadir' ? 'Hadir' : null;
                const previousStatus = registration.status;
                const previousAttended = registration.attended_at;
        
                this.scanSaving = true;
                this.scanMessage = nextStatus ? 'Menyimpan kehadiran...' : 'Menghapus status hadir...';
        
                this.saveAttendance(registration, nextStatus)
                    .then(() => {
                        registration.attended_at = nextStatus ?
                            new Date().toLocaleString('id-ID', {
                                year: 'numeric',
                                month: '2-digit',
                                day: '2-digit',
                                hour: '2-digit',
                                minute: '2-digit',
                            }) :
                            null;
                        this.scanMessage = nextStatus ?
                            `Hadir tersimpan: ${registration.full_name || '-'}` :
                            `Status hadir dibatalkan: ${registration.full_name || '-'}`;
                    })
                    .catch(() => {
                        registration.status = previousStatus;
                        registration.attended_at = previousAttended;
                        this.scanMessage = 'Gagal menyimpan perubahan.';
                    })
                    .finally(() => {
                        this.scanSaving = false;
                    });
            },
            saveAttendance(registration, status) {
                if (!registration) {
                    return Promise.reject(new Error('Data kosong'));
                }
        
                const payload = {
                    kegiatan_id: this.kegiatanId,
                    registration_id: registration.registration_id,
                    status: status,
                };
        
                return window.axios.post(this.saveUrl, payload);
            },
        }" @qr-scan-result.window="applyQrScan($event.detail.text)"
            class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-5 mb-4 sm:px-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Daftar Pendaftar</h3>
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
                                <input type="text" placeholder="NTA/Nama/Email" x-model.debounce.300ms="search"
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

                        <button type="button" @click="scannerOpen = !scannerOpen; if (!scannerOpen) { stopScanner(); }"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                            <span x-text="scannerOpen ? 'Tutup Scan' : 'Scan QR'">Scan QR</span>
                        </button>
                    </div>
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

            <div class="px-5 pb-4 sm:px-6">
                <div x-show="scannerOpen" x-cloak
                    class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900/40"
                    data-qr-scan x-ref="scanBlock">
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Scanner QR
                                    Kehadiran</h4>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Arahkan kamera ke QR NTA
                                    anggota terdaftar.</p>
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
                                    <div
                                        class="absolute left-1/2 top-1/2 h-24 w-24 -translate-x-1/2 -translate-y-1/2 rounded-lg border border-white/60">
                                    </div>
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
            <div class="px-5 pb-4 sm:px-6">
                <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                    <div
                        class="rounded-xl border border-gray-200 bg-white px-3 py-3 sm:px-4 sm:py-4 dark:border-gray-800 dark:bg-white/[0.03]">
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Daftar</div>
                        <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="totalDaftar">
                        </div>
                    </div>

                    <div
                        class="rounded-xl border border-gray-200 bg-white px-3 py-3 sm:px-4 sm:py-4 dark:border-gray-800 dark:bg-white/[0.03]">
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Hadir</div>
                        <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="totalHadir"></div>
                    </div>

                    <div
                        class="rounded-xl border border-gray-200 bg-white px-3 py-3 sm:px-4 sm:py-4 dark:border-gray-800 dark:bg-white/[0.03]">
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Tidak Hadir</div>
                        <div class="mt-1 text-lg font-semibold text-gray-900 dark:text-white" x-text="totalTidakHadir">
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="confirmOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
                <div class="absolute inset-0 bg-black/40" @click="cancelScan()"></div>
                <div class="relative z-10 w-full max-w-md rounded-2xl bg-white p-6 shadow-lg dark:bg-gray-900">
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Konfirmasi Kehadiran</h4>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Tandai hadir untuk <span class="font-semibold" x-text="pendingName"></span>
                        <span class="text-gray-500 dark:text-gray-500"
                            x-text="pendingNta ? '(' + pendingNta + ')' : ''"></span>?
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
                                <th scope="col"
                                    class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                    Status</th>
                                <th scope="col"
                                    class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <template x-for="(reg, index) in paginatedRegistrations" :key="reg.registration_id">
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white"
                                            x-text="(currentPage - 1) * itemsPerPage + index + 1"></div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400" x-text="reg.nta || '-'">
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400" x-text="reg.full_name">
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400" x-text="reg.email || '-'">
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400" x-text="reg.registered_at">
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="relative z-20 inline-block w-[160px]">
                                            <select x-model="reg.status" @change="changeStatus(reg)"
                                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-[160px] appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                                                <option value=""
                                                    class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Belum
                                                </option>
                                                <option value="Hadir"
                                                    class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Hadir
                                                </option>
                                            </select>
                                            <span
                                                class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                                <svg class="stroke-current" width="20" height="20"
                                                    viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke=""
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <button type="button"
                                            class="text-gray-700 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-500"
                                            title="Hapus" @click="openDeleteModal(reg.registration_id)">
                                            <svg class="size-5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredRegistrations.length === 0">
                                <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada anggota yang mendaftar kegiatan ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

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

            <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('adminkegiatan') }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Kembali
                    </a>

                    <a href="{{ route('adminkegiatan.edit', ['id' => $kegiatan->id]) }}"
                        class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                        Edit
                    </a>
                </div>
            </div>

            @include('admin.partials.modal', [
                'eventName' => 'open-kegiatan-registration-delete-modal',
                'idModel' => 'deleteId',
                'title' => 'Konfirmasi Hapus',
                'message' => 'Yakin ingin menghapus pendaftaran ini?',
                'formAction' => route('adminkegiatan.registration.destroy'),
                'confirmText' => 'Hapus',
                'cancelText' => 'Batal',
                'maxWidthClass' => 'max-w-md',
                'backdropClass' => 'bg-gray-400/30 backdrop-blur-[40px]',
                'hiddenFields' => [
                    'kegiatan_id' => 'kegiatanId',
                ],
            ])
        </div>

    </div>
@endsection
