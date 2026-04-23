@extends('superadmin.partials.app')
@section('title', 'Detail Organisasi')
@section('content')
    <x-common.page-breadcrumb pageTitle="Detail Organisasi" />

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('superadmin.organisasi.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                Kembali
            </a>
            <a href="{{ route('superadmin.organisasi.edit', $organisasi) }}"
                class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-medium text-white transition">
                Edit
            </a>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-4">
                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700">
                        @if (!empty($profilOrganisasi?->foto_path))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($profilOrganisasi->foto_path) }}"
                                alt="Logo {{ $profilOrganisasi?->nama ?? $organisasi->nama }}"
                                class="h-full w-full object-cover" />
                        @else
                            <div class="flex h-full w-full items-center justify-center text-xs text-gray-400">LOGO</div>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $organisasi->nama }}</h3>
                        <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            <span class="font-medium text-gray-700 dark:text-white/80">Email:</span>
                            {{ $profilOrganisasi?->email ?: '-' }}
                        </div>
                        <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            <span class="font-medium text-gray-700 dark:text-white/80">WhatsApp:</span>
                            {{ $profilOrganisasi?->no_wa ?: '-' }}
                        </div>
                        <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            <span class="font-medium text-gray-700 dark:text-white/80">Alamat:</span>
                            {{ $profilOrganisasi?->alamat ?: '-' }}
                        </div>
                    </div>
                </div>

                <div class="grid w-full gap-3 sm:grid-cols-2 lg:max-w-sm">
                    <div class="rounded-xl bg-gray-50 p-4 text-center dark:bg-gray-900/40">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Jumlah Anggota</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white/90">
                            {{ number_format($jumlahAnggota, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-4 text-center dark:bg-gray-900/40">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Jumlah Kegiatan</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white/90">
                            {{ number_format($jumlahKegiatan, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                    <p class="text-xs uppercase text-gray-500">Admin</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/80">{{ $admin?->name ?? '-' }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                    <p class="text-xs uppercase text-gray-500">Email Admin</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/80">{{ $admin?->email ?? '-' }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                    <p class="text-xs uppercase text-gray-500">Email Organisasi</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/80">
                        {{ $profilOrganisasi?->email ?: '-' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Daftar Kegiatan</h4>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Total: {{ number_format($jumlahKegiatan, 0, ',', '.') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-gray-200 border-y text-left text-xs font-medium text-gray-500 dark:border-gray-700 dark:text-gray-400">
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Kegiatan</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Lokasi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($kegiatanList as $index => $kegiatan)
                            @php
                                $status = $kegiatan->status_label ?? '-';
                                $statusClass = match ($status) {
                                    'Akan dimulai' => 'bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300',
                                    'Sedang berlangsung' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                                    'Selesai' => 'bg-gray-100 text-gray-700 dark:bg-gray-700/40 dark:text-gray-200',
                                    default => 'bg-gray-50 text-gray-600 dark:bg-gray-700/30 dark:text-gray-300',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white/90">
                                    {{ $kegiatan->nama }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d M Y') : '-' }}
                                    @if ($kegiatan->tanggalselesai)
                                        &ndash; {{ $kegiatan->tanggalselesai->format('d M Y') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $kegiatan->lokasi ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $kegiatan->keterangan ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada kegiatan untuk organisasi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
