@extends('admin.partials.app')
@section('title', 'Edit Buku Peminjaman')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Buku Peminjaman" />

    @php
        $selectedInventaris = null;
        if (!empty($peminjaman->inventaris_id) && $peminjaman->relationLoaded('inventaris') && $peminjaman->inventaris) {
            $selectedInventaris = [
                'id' => $peminjaman->inventaris->id,
                'nama' => $peminjaman->inventaris->nama,
                'merk' => $peminjaman->inventaris->merk,
                'jumlah' => $peminjaman->inventaris->jumlah,
            ];
        } elseif (!empty($peminjaman->inventaris_id) && $peminjaman->inventaris) {
            $selectedInventaris = [
                'id' => $peminjaman->inventaris->id,
                'nama' => $peminjaman->inventaris->nama,
                'merk' => $peminjaman->inventaris->merk,
                'jumlah' => $peminjaman->inventaris->jumlah,
            ];
        }
        $initialQuery = $selectedInventaris
            ? trim(($selectedInventaris['nama'] ?? '') . ' - ' . ($selectedInventaris['merk'] ?? ''))
            : ($peminjaman->barang ?? '');
    @endphp

    <div class="space-y-6">
        <x-common.component-card title="Form Edit Buku Peminjaman">
            <form method="POST" action="{{ route('adminbukupeminjaman.update') }}" class="p-6 space-y-5" x-data="{
                query: @js(old('inventaris_query', $initialQuery)),
                loading: false,
                results: [],
                selected: @js($selectedInventaris),
                triedSubmit: false,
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
                        const url = `{{ route('admininventaris.search') }}?q=${encodeURIComponent(q)}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) throw new Error('Gagal memuat inventaris');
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
                pick(item) {
                    this.selected = item;
                    this.results = [];
                    this.open = false;
                    this.query = `${item.nama}${item.merk ? ' - ' + item.merk : ''}`;
                },
                clearSelection() {
                    this.selected = null;
                    this.query = '';
                    this.results = [];
                    this.open = false;
                }
            }" @click.away="open = false" @submit.prevent="triedSubmit = true; if(!selected){ return; } $el.submit();">
                @csrf
                <input type="hidden" name="id" value="{{ $peminjaman->id }}" />
                <input type="hidden" name="inventaris_id" :value="selected?.id ?? ''" />
                <input type="hidden" name="inventaris_query" x-model="query" />

                <div>
                    <label for="tanggal_pinjam" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal Pinjam
                    </label>
                    <input id="tanggal_pinjam" name="tanggal_pinjam" type="date" value="{{ old('tanggal_pinjam', optional($peminjaman->tanggal_pinjam)->format('Y-m-d')) }}"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('tanggal_pinjam')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_peminjam" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Peminjam
                    </label>
                    <input id="nama_peminjam" name="nama_peminjam" type="text" value="{{ old('nama_peminjam', $peminjaman->nama_peminjam) }}" placeholder="Nama"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('nama_peminjam')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="barang" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Barang
                    </label>
                    <div class="relative">
                        <input id="barang" type="text" x-model="query" @input="scheduleSearch()" placeholder="Ketik nama/merk (min 2 huruf)"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-28 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                        <button type="button" @click="clearSelection()" x-show="query"
                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                            Reset
                        </button>

                        <div x-show="open" x-cloak
                            class="absolute z-40 mt-2 w-full rounded-lg border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                            <div class="p-3 text-sm text-gray-500 dark:text-gray-400" x-show="loading">Memuat...</div>

                            <template x-if="!loading && results.length === 0">
                                <div class="p-3 text-sm text-gray-500 dark:text-gray-400">Tidak ada hasil.</div>
                            </template>

                            <template x-for="inv in results" :key="inv.id">
                                <button type="button" @click="pick(inv)"
                                    class="w-full px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                                    <div class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="inv.nama"></div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        <span x-text="inv.merk ?? ''"></span>
                                        <span x-show="inv.jumlah != null" class="ml-2">• Stok: <span x-text="inv.jumlah"></span></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                    <template x-if="selected">
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Dipilih: <span class="font-medium" x-text="selected.nama"></span>
                            <span x-show="selected.merk">(<span x-text="selected.merk"></span>)</span>
                            <span x-show="selected.jumlah != null">• Stok: <span x-text="selected.jumlah"></span></span>
                        </div>
                    </template>
                    <template x-if="triedSubmit && !selected">
                        <p class="mt-1 text-xs text-red-500">Silakan pilih barang dari hasil pencarian.</p>
                    </template>
                    @error('inventaris_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah
                    </label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $peminjaman->jumlah) }}" placeholder="1"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_kembali" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal Kembali (opsional)
                    </label>
                    <input id="tanggal_kembali" name="tanggal_kembali" type="date" value="{{ old('tanggal_kembali', optional($peminjaman->tanggal_kembali)->format('Y-m-d')) }}"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    @error('tanggal_kembali')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keterangan" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Keterangan (opsional)
                    </label>
                    <textarea id="keterangan" name="keterangan" rows="4" placeholder="Keterangan"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">{{ old('keterangan', $peminjaman->keterangan) }}</textarea>
                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" size="sm" variant="primary" x-bind:disabled="!selected" x-bind:class="!selected ? 'opacity-50 cursor-not-allowed' : ''">Update</x-ui.button>

                    <a href="{{ route('adminbukupeminjaman') }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection
