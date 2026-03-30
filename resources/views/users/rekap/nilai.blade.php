@extends('users.partials.app')

@section('content')
    <div class="rounded-3xl border border-gray-200 bg-white p-6 lg:p-8 dark:border-gray-800 dark:bg-gray-900 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Rekap Nilai</h4>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('users.dashboard.index') }}" class="text-sm rounded-lg px-3 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">Kembali</a>
            </div>
        </div>

        @if (!empty($semesterGroups) && $semesterGroups->count())
            <div class="space-y-4">
                @foreach ($semesterGroups as $group)
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300">Semester
                                {{ $group['semester']->semester }} — {{ $group['semester']->tahun }}</h5>
                        </div>

                        @if (count($group['items']) > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach ($group['items'] as $item)
                                    <div
                                        class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-800/20">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                                {{ $item->full_name }}</p>
                                            <p class="text-xs text-gray-500">Kelas:
                                                {{ $item->kelas ?: '-' }}</p>
                                        </div>
                                        <div class="ml-4 text-right">
                                            <div class="text-sm font-medium text-gray-800 dark:text-white/90">
                                                {{ $item->nilai }}</div>
                                            <div class="text-xs text-gray-500">Nilai Akhir</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div
                                class="rounded-md border border-dashed border-gray-200 bg-gray-50 py-6 text-center dark:border-gray-700 dark:bg-gray-800/20">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada nilai untuk semester ini.</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @elseif (!empty($nilaiItems) && $nilaiItems->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($nilaiItems as $item)
                    <div
                        class="flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-800/20">
                        <div>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $item->full_name }}</p>
                            <p class="text-xs text-gray-500">No: {{ $item->student_no ?: '-' }} • Kelas:
                                {{ $item->kelas ?: '-' }}</p>
                        </div>
                        <div class="ml-4 text-right">
                            <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $item->nilai }}</div>
                            <div class="text-xs text-gray-500">Nilai Akhir</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-md border border-gray-200 bg-white p-6 text-center dark:border-gray-700 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data nilai untuk ditampilkan.</p>
            </div>
        @endif
    </div>
@endsection
