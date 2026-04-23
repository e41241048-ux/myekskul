@extends('panels.app')
@section('title', 'Show Data Anggota')
@section('content')
    <div class="no-print">
        <x-common.page-breadcrumb pageTitle="Detail Anggota" />

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('adminanggota') }}"
                    class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                    Kembali
                </a>

                <a href="{{ route('adminanggota.edit', ['id' => $anggota->id]) }}"
                    class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                    Edit
                </a>
            </div>

            <button type="button" onclick="window.print()"
                class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <style>
        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            html,
            body {
                margin: 0 !important;
                padding: 0 !important;
                background-color: #ffffff !important;
                /* Dipertegas menjadi putih solid */
                -webkit-print-color-adjust: exact;
                /* Memaksa browser mencetak warna background */
                print-color-adjust: exact;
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
                background-color: #ffffff !important;
                /* Tambahan background solid */
            }

            .a4-sheet {
                width: 210mm !important;
                min-height: 297mm !important;
                margin: 0 !important;
                padding: 12mm;
                box-shadow: none !important;
                background-color: #ffffff !important;
                /* Tambahan background solid */
            }

            .no-print {
                display: none !important;
            }
        }

        /* Style dasar untuk layar (non-print) */
        .a4-sheet {
            width: 100%;
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background-color: #ffffff !important;
            /* Memastikan tidak transparan di layar */
            color: #111827;
        }

        .pdf-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pdf-table th,
        .pdf-table td {
            border: 1px solid #111827;
            padding: 6px 8px;
            vertical-align: top;
            font-size: 12px;
            line-height: 1.4;
        }

        .pdf-kv {
            width: 100%;
            border-collapse: collapse;
        }

        .pdf-kv td {
            padding: 4px 0;
            font-size: 12px;
            line-height: 1.35;
        }

        .pdf-kv .k {
            width: 38%;
            padding-right: 8px;
        }

        .pdf-kv .sep {
            width: 12px;
        }
    </style>

    <div class="print-area">
        <div class="a4-sheet bg-white shadow-theme-xs ring-1 ring-gray-200 dark:ring-0 dark:shadow-none">
            <div class="p-4 sm:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                    <div class="flex items-start gap-4">
                        <div class="h-16 w-16 shrink-0 overflow-hidden rounded border border-gray-300">
                            @if (!empty($profilOrganisasi?->foto_path))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($profilOrganisasi->foto_path) }}"
                                    alt="Logo" class="h-full w-full object-cover" />
                            @else
                                <div class="h-full w-full flex items-center justify-center text-[10px] text-gray-500">LOGO
                                </div>
                            @endif
                        </div>
                        <div>
                            <div class="text-sm font-semibold uppercase tracking-wide">
                                {{ $profilOrganisasi?->nama ?: 'Profil Organisasi' }}
                            </div>
                            <div class="text-xs text-gray-700">
                                {{ $profilOrganisasi?->alamat ?: '-' }}
                            </div>
                            <div class="mt-1 text-xs text-gray-700">
                                <span>Email: {{ $profilOrganisasi?->email ?: '-' }}</span>
                                <span class="mx-2">|</span>
                                <span>WA: {{ $profilOrganisasi?->no_wa ?: '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="sm:text-right">
                        <div class="text-base font-bold uppercase tracking-wide">Profil Anggota</div>
                        <div class="text-xs text-gray-700">NTA: {{ $anggota->nta }}</div>
                    </div>
                </div>

                <div class="my-4 border-t border-gray-900"></div>

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 sm:col-span-4">
                        <div class="p-3">
                            <div class="text-xs font-semibold">FOTO</div>
                            <div class="mt-2 w-[30mm] h-[40mm] mx-auto overflow-hidden">
                                @if (!empty($anggotaAvatarUrl))
                                    <img src="{{ $anggotaAvatarUrl }}" alt="Foto Profil"
                                        class="h-full w-full object-cover" />
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 sm:col-span-8">
                        <div class="p-4">
                            <div class="text-xs font-bold uppercase tracking-wide">Identitas</div>
                            <div class="mt-3">
                                <table class="pdf-kv">
                                    <tr>
                                        <td class="k">Nama Lengkap</td>
                                        <td class="sep">:</td>
                                        <td>{{ $anggota->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <td class="k">Tempat, Tanggal Lahir</td>
                                        <td class="sep">:</td>
                                        <td>
                                            {{ $anggota->tempat_lahir ?: '-' }},
                                            {{ $anggota->tanggal_lahir ? $anggota->tanggal_lahir->format('d-m-Y') : '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="k">Jenis Kelamin</td>
                                        <td class="sep">:</td>
                                        <td>{{ $anggota->gender ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="k">Kelas</td>
                                        <td class="sep">:</td>
                                        <td>{{ $anggota->kelas ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="k">Jabatan</td>
                                        <td class="sep">:</td>
                                        <td>{{ $anggota->jabatan ?: 'Anggota' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="k">Agama</td>
                                        <td class="sep">:</td>
                                        <td>{{ $anggota->agama ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="k">Email</td>
                                        <td class="sep">:</td>
                                        <td>{{ $anggota->email ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="k">No HP</td>
                                        <td class="sep">:</td>
                                        <td>{{ $anggota->no_hp ?: '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <div class="mb-2 text-xs font-bold uppercase tracking-wide">Riwayat Kegiatan</div>
                    <div class="overflow-x-auto">
                        <table class="pdf-table min-w-[520px]">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Nama Kegiatan</th>
                                    <th style="width: 90px;">Tanggal</th>
                                    <th style="width: 90px;">Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayatKegiatan as $index => $row)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $row->kegiatan ?: '-' }}</td>
                                        <td>{{ $row->tanggal ? \Illuminate\Support\Carbon::parse($row->tanggal)->format('d-m-Y') : '-' }}
                                        </td>
                                        <td>{{ $row->status ?: '-' }}</td>
                                        <td>{{ $row->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center;">Belum ada riwayat kegiatan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-8">
                    <div class="mb-2 text-xs font-bold uppercase tracking-wide">Nilai Per Semester</div>
                    <div class="overflow-x-auto">
                        <table class="pdf-table min-w-[420px]">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Semester</th>
                                    <th style="width: 80px;">Tahun</th>
                                    <th style="width: 80px;">Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($nilaiPerSemester as $index => $row)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $row->semester ?? '-' }}</td>
                                        <td>{{ $row->tahun ?? '-' }}</td>
                                        <td>{{ $row->nilai !== null ? $row->nilai : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align:center;">Belum ada nilai per semester.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
