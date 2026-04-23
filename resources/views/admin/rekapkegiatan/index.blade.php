@extends('admin.partials.app')
@section('title', 'Rekap Kegiatan')
@section('content')
    <x-common.page-breadcrumb pageTitle="Rekap Kegiatan" />

    <div class="space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Rekap Kegiatan</h3>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <form method="GET" action="{{ route('adminrekapkegiatan') }}"
                        class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="relative">
                            <select name="kegiatan"
                                class="h-[42px] w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 pr-10 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800 xl:w-[240px]">
                                <option value="">-- Pilih Kegiatan --</option>
                                @foreach ($kegiatanOptions as $opt)
                                    <option value="{{ $opt->id }}" @selected(($kegiatan ?? '') === $opt->id)>
                                        {{ $opt->nama }} @if($opt->tanggalmulai) ({{ $opt->tanggalmulai->format('d M Y') }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit"
                            class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
                            Cari
                        </button>

                    </form>

                    @if (($showResult ?? false) === true)
                        <a href="{{ route('adminrekapkegiatan.pdf', ['kegiatan' => ($kegiatan ?? request()->get('kegiatan'))]) }}" target="_blank"
                            class="bg-green-500 shadow-theme-xs hover:bg-green-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">
                            Cetak PDF
                        </a>
                    @endif
                </div>
            </div>

            @if (($showResult ?? false) === true)
                <div class="overflow-hidden">
                    <div class="max-w-full px-5 overflow-x-auto sm:px-6">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-gray-200 border-y dark:border-gray-700">
                                    <th scope="col" class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Nama Kegiatan</th>
                                    <th scope="col" class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Peserta</th>
                                    <th scope="col" class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($rows as $row)
                                        <tr class="align-top">
                                            <td class="py-3">
                                                <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $row->nama }}</div>
                                                <div class="text-xs text-slate-400">{{ $row->lokasi ?? '-' }}</div>
                                            </td>
                                            <td class="py-3">
                                                <div class="text-sm text-slate-800 dark:text-white">
                                                    @if(!empty($row->registrations) && count($row->registrations) > 0)
                                                        <ul class="list-disc pl-4">
                                                            @foreach($row->registrations as $reg)
                                                                <li>
                                                                    {{ $reg->anggota?->nama ?? $reg->user?->name ?? '—' }} @if($reg->hadir) (Hadir) @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        -
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <div class="text-sm text-slate-800 dark:text-white">{{ $row->keterangan ?? '-' }}</div>
                                            </td>
                                        </tr>
                                    @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
