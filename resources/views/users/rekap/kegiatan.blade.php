@extends('users.partials.app')

@section('content')
    <div class="rounded-3xl border border-gray-200 bg-white p-6 lg:p-8 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Rekap Kegiatan</h4>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('users.dashboard.index') }}" class="text-sm rounded-lg px-3 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">Kembali</a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4">
            <section>
                <h5 class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Kegiatan diikuti</h5>
                @if (!empty($kegiatanItems) && $kegiatanItems->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($kegiatanItems as $kegiatan)
                                <div class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-800/20">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $kegiatan->nama }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d M Y') : '-' }}
                                        @if ($kegiatan->tanggalselesai)
                                            &ndash; {{ $kegiatan->tanggalselesai->format('d M Y') }}
                                        @endif
                                        @if (!empty($kegiatan->lokasi))
                                            • {{ $kegiatan->lokasi }}
                                        @endif
                                    </p>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $kegiatan->status_label }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                        <div class="rounded-md border border-dashed border-gray-200 bg-gray-50 py-6 text-center dark:border-gray-700 dark:bg-gray-800/20">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada kegiatan yang diikuti.</p>
                        </div>
                @endif
            </section>
        </div>
    </div>
@endsection
