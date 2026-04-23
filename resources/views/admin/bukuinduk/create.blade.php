@extends('panels.app')
@section('title', 'Tambah Buku Induk')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Buku Induk" />

    <div class="space-y-6">
        <x-common.component-card title="Form Buku Induk">
            <form method="POST" action="{{ route('adminbukuinduk.store') }}" class="p-6 space-y-5" x-data="{
                query: '',
                loading: false,
                results: [],
                selected: null,
                open: false,
                _timer: null,
                async search() {
                    const q = (this.query || '').trim();
                    this.selected = null;
                    if (q.length < 2) {
                        this.results = [];
                        this.open = false;
                        return;
                    }
                    this.loading = true;
                    this.open = true;
                    try {
                        const url = `{{ route('adminanggota.search') }}?q=${encodeURIComponent(q)}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) throw new Error('Gagal memuat data anggota');
                        const data = await res.json();
                        this.results = Array.isArray(data) ? data : [];
                    } catch (e) {
                        this.results = [];
                    } finally {
                        this.loading = false;
                    }
                },
                scheduleSearch() {
                    clearTimeout(this._timer);
                    this._timer = setTimeout(() => this.search(), 250);
                },
                pick(member) {
                    this.selected = member;
                    this.results = [];
                    this.open = false;
                    this.query = `${member.nta} - ${member.nama_lengkap}`;
                },
                clearSelection() {
                    this.selected = null;
                    this.query = '';
                    this.results = [];
                    this.open = false;
                }
            }"
                @click.away="open = false">
                @csrf

                <input type="hidden" name="anggota_id" :value="selected?.id ?? ''" />

                <div>
                    <label for="anggota_search" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Cari Anggota
                    </label>
                    <div class="relative">
                        <input id="anggota_search" type="text" x-model="query" @input="scheduleSearch()"
                            placeholder="Ketik NTA / nama / email (min 2 huruf)"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-28 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                        <button type="button" @click="clearSelection()" x-show="query"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                            Reset
                        </button>

                        <div x-show="open" x-cloak
                            class="absolute z-40 mt-2 w-full rounded-lg border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                            <div class="p-3 text-sm text-gray-500 dark:text-gray-400" x-show="loading">
                                Memuat...
                            </div>

                            <template x-if="!loading && results.length === 0">
                                <div class="p-3 text-sm text-gray-500 dark:text-gray-400">Tidak ada hasil.</div>
                            </template>

                            <template x-for="member in results" :key="member.id">
                                <button type="button" @click="pick(member)"
                                    class="w-full px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                                    <div class="text-sm font-medium text-gray-800 dark:text-white/90"
                                        x-text="member.nama_lengkap"></div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        <span x-text="member.nta"></span>
                                        <span x-show="member.email">• <span x-text="member.email"></span></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                    @error('anggota_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Detail Anggota
                    </label>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <input type="text" :value="selected?.nta ?? ''" placeholder="NTA" readonly
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 opacity-70 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        <input type="text" :value="selected?.nama_lengkap ?? ''" placeholder="Nama lengkap" readonly
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 opacity-70 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        <input type="text" :value="selected?.gender ?? ''" placeholder="Jenis kelamin" readonly
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 opacity-70 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        <input type="text" :value="selected?.email ?? ''" placeholder="Email" readonly
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 opacity-70 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                </div>

                <div>
                    <label for="angkatan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Angkatan
                    </label>
                    <input id="angkatan" name="angkatan" type="number" inputmode="numeric" min="1900" max="{{ now()->addYear()->year }}" step="1"
                        value="{{ old('angkatan') }}" placeholder="Contoh: 2025"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('angkatan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" size="sm" variant="primary">Tambah</x-ui.button>

                    <a href="{{ route('adminbukuinduk') }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
