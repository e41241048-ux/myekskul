@extends('users.partials.app')
@section('title', 'Dashboard')
@section('content')
    <!-- Banner (match provided design) -->
    <div class="mb-6">
        <div
            class="mx-auto max-w-full rounded-md border border-blue-200 bg-blue-50/70 p-4 text-blue-700 shadow-sm dark:bg-blue-900/20 dark:border-blue-700 dark:text-blue-200">
            <div class="flex items-center justify-center gap-4">
                <div class="text-center">
                    <p class="text-sm font-semibold">Hai, {{ strtoupper($profileFullName) }}. Selamat Datang di Dashboard
                        Anggota</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Configuration -->
    @php
        $activeClass =
            "'shadow-sm bg-white text-brand-600 dark:bg-gray-800 dark:text-brand-400 ring-1 ring-gray-200/50 dark:ring-gray-700/50'";
        $inactiveClass =
            "'text-gray-500 hover:bg-gray-100/80 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-800/50 dark:hover:text-gray-200'";

        $ttl = '-';
        if ($anggota?->tempat_lahir || $anggota?->tanggal_lahir) {
            $tempat = $anggota?->tempat_lahir ?: '';
            $koma = $anggota?->tempat_lahir && $anggota?->tanggal_lahir ? ', ' : '';
            $tanggal = $anggota?->tanggal_lahir ? $anggota->tanggal_lahir->format('d-m-Y') : '';
            $ttl = $tempat . $koma . $tanggal;
        }

        $profilInfos = [
            ['label' => 'Nama Lengkap', 'value' => $profileFullName, 'span' => '', 'class' => ''],
            ['label' => 'Tempat, Tanggal Lahir', 'value' => $ttl, 'span' => '', 'class' => ''],
            ['label' => 'Kelas', 'value' => $profileClassLabel, 'span' => '', 'class' => ''],
            ['label' => 'Agama', 'value' => $anggota?->agama ?: '-', 'span' => '', 'class' => ''],
            ['label' => 'Alamat Email', 'value' => $profileEmail, 'span' => '', 'class' => 'break-words'],
            ['label' => 'No. WhatsApp', 'value' => $profilePhone, 'span' => '', 'class' => ''],
            [
                'label' => 'Alamat',
                'value' => $anggota?->alamat ?: '-',
                'span' => 'sm:col-span-2',
                'class' => 'whitespace-pre-line',
            ],
        ];

        $rekapMenus = [
            [
                'route' => route('users.rekap.kegiatan'),
                'title' => 'Rekap Kegiatan',
                'desc' => 'Ringkasan partisipasi dan status kegiatan yang Anda ikuti.',
                'icon' =>
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />',
            ],
            [
                'route' => route('users.rekap.nilai'),
                'title' => 'Rekap Nilai',
                'desc' => 'Kumpulan nilai dan penilaian yang Anda terima di organisasi.',
                'icon' =>
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />',
            ],
            [
                'route' => route('users.rekap.daftarhadir'),
                'title' => 'Daftar Hadir',
                'desc' => 'Riwayat kehadiran Anda pada setiap pertemuan atau kegiatan.',
                'icon' =>
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
            ],
        ];
    @endphp

    <div x-data="dashboardTabs()" class="flex flex-col gap-6">

        <!-- Navigation Tabs -->
        <div class="no-scrollbar flex w-full flex-nowrap items-center gap-2 overflow-x-auto rounded-2xl border border-gray-200/80 bg-gray-50/80 p-1.5 backdrop-blur-sm dark:border-gray-800/80 dark:bg-gray-900/50 shadow-sm"
            role="tablist" aria-label="Dashboard user">

            <button type="button" role="tab" :aria-selected="activeTab === 'profil'" @click="activeTab = 'profil'"
                class="shrink-0 whitespace-nowrap flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                :class="activeTab === 'profil' ? {{ $activeClass }} : {{ $inactiveClass }}">
                <span>Profil</span>
            </button>

            <button type="button" role="tab" :aria-selected="activeTab === 'kegiatan'" @click="activeTab = 'kegiatan'"
                class="shrink-0 whitespace-nowrap flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition-all duration-200 relative"
                :class="activeTab === 'kegiatan' ? {{ $activeClass }} : {{ $inactiveClass }}">
                <span>Kegiatan</span>
                <template x-if="kegiatanBaru && kegiatanBaru > 0">
                    <span class="absolute -top-1 right-0 h-4 w-4 flex items-center justify-center">
                        <span
                            class="h-2 w-2 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-900 animate-pulse"></span>
                    </span>
                </template>
                <span
                    class="ml-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full px-1.5 text-[10px] font-bold text-gray-700 dark:text-gray-300 bg-gray-200/70 dark:bg-gray-700">
                    {{ (int) ($kegiatanCount ?? 0) }}
                </span>
            </button>

            <button type="button" role="tab" :aria-selected="activeTab === 'rekap'" @click="activeTab = 'rekap'"
                class="shrink-0 whitespace-nowrap flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                :class="activeTab === 'rekap' ? {{ $activeClass }} : {{ $inactiveClass }}">
                <span>Rekap</span>
            </button>

            <button type="button" role="tab" :aria-selected="activeTab === 'cetak'" @click="activeTab = 'cetak'"
                class="shrink-0 whitespace-nowrap flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition-all duration-200"
                :class="activeTab === 'cetak' ? {{ $activeClass }} : {{ $inactiveClass }}">
                <span>Unduh</span>
            </button>
        </div>

        <div x-show="activeTab === 'profil'" x-cloak>
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Avatar & Quick Action -->
                <div
                    class="xl:col-span-1 rounded-3xl border border-dashed border-gray-300 bg-white p-6 dark:border-gray-700 dark:bg-gray-900 shadow-sm flex flex-col items-center text-center relative overflow-hidden">
                    <div
                        class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-brand-50 to-white dark:from-brand-900/20 dark:to-gray-900">
                    </div>

                    <div
                        class="relative z-10 mb-4 mt-4 h-48 w-36 shrink-0 overflow-hidden rounded-2xl border-4 border-white shadow-lg dark:border-gray-800">
                        <img src="{{ $profileAvatarUrl }}" alt="{{ $profileFullName }}"
                            class="h-full w-full object-cover" />
                    </div>

                    <h4 class="relative z-10 text-xl font-bold text-gray-800 dark:text-white/90">
                        {{ $profileFullName }}
                    </h4>
                    <p class="relative z-10 text-sm font-medium text-brand-600 dark:text-brand-400 mb-6">
                        NTA: {{ $anggota?->nta ?: '-' }}
                    </p>

                    <form method="POST" action="{{ route('users.dashboard.profile.update') }}"
                        enctype="multipart/form-data" class="w-full relative z-10">
                        @csrf
                        @method('PUT')

                        <input id="quick-upload-foto" type="file" name="foto" accept="image/*" class="hidden"
                            onchange="if (this.files && this.files.length) { this.form.submit(); }" />

                        <label for="quick-upload-foto"
                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:border-brand-500 hover:bg-brand-50 hover:text-brand-600 dark:border-gray-700 dark:bg-gray-800/50 dark:text-gray-400 dark:hover:border-brand-500 dark:hover:bg-brand-500/10 dark:hover:text-brand-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                            Ubah Foto Profil
                        </label>
                    </form>
                </div>

                <!-- Info Grid -->
                <div
                    class="xl:col-span-2 rounded-3xl border border-dashed border-gray-300 bg-white p-6 lg:p-8 dark:border-gray-700 dark:bg-gray-900 shadow-sm">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 dark:text-white/90">Informasi Pribadi</h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Detail data diri Anda yang terdaftar di
                                sistem.</p>
                        </div>
                        <button
                            class="inline-flex items-center gap-2 rounded-xl bg-gray-50 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                            @click="$dispatch('open-profile-info-modal')">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.89 1.113l-3.122.78a.75.75 0 01-.91-.91l.78-3.122a4.5 4.5 0 011.113-1.89l13.75-13.75zM18.25 6.75l-1.5-1.5" />
                            </svg>
                            Edit
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ($profilInfos as $info)
                            <div
                                class="rounded-2xl border border-dashed border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-gray-800/20 {{ $info['span'] }}">
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ $info['label'] }}</p>
                                <p class="mt-1 font-medium text-gray-800 dark:text-white/90 {{ $info['class'] }}">
                                    {{ $info['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Profile Info Modal -->
            <x-ui.modal :isOpen="$errors->any()" openEvent="open-profile-info-modal" class="max-w-[700px]">
                <div
                    class="no-scrollbar relative w-full max-w-[700px] overflow-y-auto rounded-3xl bg-white p-4 dark:bg-gray-900 lg:p-11">
                    <div class="px-2 pr-14">
                        <h4 class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">
                            Ubah Informasi Pribadi
                        </h4>
                        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
                            Perbarui detail Anda agar profil tetap terbaru.
                        </p>
                    </div>
                    <form method="POST" action="{{ route('users.dashboard.profile.update') }}" class="flex flex-col"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @if ($anggota)
                            <input type="hidden" name="anggota_id" value="{{ $anggota->id }}" />
                        @endif
                        <div class="custom-scrollbar h-[458px] overflow-y-auto p-2">
                            <div class="mt-7">
                                <h5 class="mb-5 text-lg font-medium text-gray-800 dark:text-white/90 lg:mb-6">
                                    Informasi Pribadi
                                </h5>

                                <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                                    <div class="col-span-2">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            NTA
                                        </label>
                                        <input type="text" value="{{ $anggota?->nta ?: '-' }}" disabled
                                            class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-500 shadow-theme-xs placeholder:text-gray-400 dark:border-gray-700 dark:bg-gray-900 dark:text-white/40" />
                                    </div>

                                    <div class="col-span-2">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            Nama Lengkap
                                        </label>
                                        <input type="text" name="full_name"
                                            value="{{ old('full_name', $profileFullName) }}"
                                            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                                        @error('full_name')
                                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-span-2">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            Tempat, Tanggal Lahir
                                        </label>

                                        <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                                            <div>
                                                <input type="text" name="tempat_lahir" placeholder="Tempat Lahir"
                                                    value="{{ old('tempat_lahir', $anggota?->tempat_lahir) }}"
                                                    {{ $anggota ? '' : 'disabled' }}
                                                    class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 disabled:opacity-60" />
                                                @error('tempat_lahir')
                                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <input type="date" name="tanggal_lahir"
                                                    value="{{ old('tanggal_lahir', $anggota?->tanggal_lahir?->format('Y-m-d')) }}"
                                                    {{ $anggota ? '' : 'disabled' }}
                                                    class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 disabled:opacity-60" />
                                                @error('tanggal_lahir')
                                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-span-2">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            Kelas
                                        </label>
                                        <input type="text" name="kelas"
                                            value="{{ old('kelas', $anggota?->kelas) }}" maxlength="20"
                                            {{ $anggota ? '' : 'disabled' }}
                                            class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 disabled:opacity-60" />
                                        @error('kelas')
                                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-span-2">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            Agama
                                        </label>
                                        <input type="text" name="agama"
                                            value="{{ old('agama', $anggota?->agama) }}" {{ $anggota ? '' : 'disabled' }}
                                            class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 disabled:opacity-60" />
                                        @error('agama')
                                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-span-2">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            Alamat
                                        </label>
                                        <textarea name="alamat" rows="3" placeholder="Alamat"
                                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">{{ old('alamat', $anggota?->alamat) }}</textarea>
                                        @error('alamat')
                                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-span-2 lg:col-span-1">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            Alamat Email
                                        </label>
                                        <input type="email" name="email" value="{{ old('email', $profileEmail) }}"
                                            class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                                        @error('email')
                                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-span-2 lg:col-span-1">
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            No. WhatsApp
                                        </label>
                                        <input type="text" name="no_wa"
                                            value="{{ old('no_wa', $profilePhone === '-' ? '' : $profilePhone) }}"
                                            class="dark:bg-dark-900 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                                        @error('no_wa')
                                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 px-2 mt-6 lg:justify-end">
                            <button @click="open = false" type="button"
                                class="flex w-full justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] sm:w-auto">
                                Tutup
                            </button>
                            <button type="submit"
                                class="flex w-full justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 sm:w-auto">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </x-ui.modal>
        </div>

        <div x-show="activeTab === 'kegiatan'" x-cloak>
            <div
                class="rounded-3xl border border-dashed border-gray-300 bg-white p-6 lg:p-8 dark:border-gray-700 dark:bg-gray-900 shadow-sm">
                <div class="mb-8">
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white/90">Daftar Kegiatan</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Jelajahi dan daftar kegiatan yang tersedia di
                        organisasi Anda.</p>
                </div>

                @if (!empty($kegiatanItems) && $kegiatanItems->count())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($kegiatanItems as $kegiatan)
                            @php
                                $isRegistered = in_array((int) $kegiatan->id, $registeredKegiatanIds ?? [], true);
                                $isNew = $kegiatan->created_at >= now()->subDay();
                            @endphp

                            <div
                                class="group relative flex flex-col items-center justify-center overflow-hidden rounded-3xl border border-dashed {{ $isNew ? 'border-brand-300 bg-brand-50/30 dark:border-brand-800/50 dark:bg-brand-900/10' : 'border-gray-300 bg-white dark:border-gray-700 dark:bg-gray-800/20' }} p-8 text-center transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-500/10 hover:border-brand-300 dark:hover:border-brand-700">
                                @if ($isNew)
                                    <span
                                        class="absolute top-4 right-4 shrink-0 inline-flex items-center rounded-full bg-orange-100 px-2.5 py-0.5 text-xs font-semibold text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                                        Baru
                                    </span>
                                @endif

                                <div
                                    class="mb-5 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 group-hover:scale-110 transition-transform duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                                    </svg>
                                </div>

                                <h5
                                    class="mb-2 text-lg font-bold text-gray-800 dark:text-white/90 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                    {{ $kegiatan->nama }}
                                </h5>

                                <div
                                    class="mb-6 flex flex-col items-center gap-1 text-sm text-gray-500 dark:text-gray-400">
                                    <span>
                                        {{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d M Y') : '-' }}
                                        @if ($kegiatan->tanggalselesai)
                                            - {{ $kegiatan->tanggalselesai->format('d M Y') }}
                                        @endif
                                    </span>
                                    @if (!empty($kegiatan->lokasi))
                                        <span class="truncate">{{ $kegiatan->lokasi }}</span>
                                    @endif
                                    <span
                                        class="mt-1 inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                        Status: {{ $kegiatan->status_label }}
                                    </span>
                                </div>

                                @if ($isRegistered)
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-600 dark:bg-green-500/10 dark:text-green-400 mt-auto">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                        Telah Terdaftar
                                    </span>
                                @else
                                    <button type="button"
                                        @click='openConfirm({{ $kegiatan->id }}, {!! json_encode($kegiatan->nama) !!})'
                                        class="inline-flex items-center gap-2 rounded-full bg-gray-50 px-4 py-2 text-sm font-semibold text-brand-600 transition group-hover:bg-brand-500 group-hover:text-white dark:bg-gray-800 dark:text-brand-400 dark:group-hover:bg-brand-500 dark:group-hover:text-white mt-auto">
                                        Daftar Sekarang
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div
                        class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-gray-300 bg-gray-50 p-12 text-center dark:border-gray-700 dark:bg-gray-800/50">
                        <div
                            class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </div>
                        <h5 class="mb-1 text-lg font-bold text-gray-800 dark:text-white/90">Belum Ada Kegiatan</h5>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Saat ini belum ada kegiatan yang tersedia untuk
                            Anda ikuti.</p>
                    </div>
                @endif
            </div>
        </div>

        <div x-show="activeTab === 'rekap'" x-cloak>
            <div
                class="rounded-3xl border border-dashed border-gray-300 bg-white p-6 lg:p-8 dark:border-gray-700 dark:bg-gray-900 shadow-sm">
                <div class="mb-8">
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white/90">Rekap Aktivitas</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih menu di bawah untuk melihat rincian
                        aktivitas dan pencapaian Anda.</p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($rekapMenus as $menu)
                        <a href="{{ $menu['route'] }}"
                            class="group relative flex flex-col items-center justify-center overflow-hidden rounded-3xl border border-dashed border-gray-300 bg-white p-8 text-center transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-500/10 hover:border-brand-300 dark:border-gray-700 dark:bg-gray-800/20 dark:hover:border-brand-700">
                            <div
                                class="mb-5 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                    {!! $menu['icon'] !!}
                                </svg>
                            </div>
                            <h5
                                class="mb-2 text-lg font-bold text-gray-800 dark:text-white/90 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                {{ $menu['title'] }}</h5>
                            <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">{{ $menu['desc'] }}</p>
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-gray-50 px-4 py-2 text-sm font-semibold text-brand-600 transition group-hover:bg-brand-500 group-hover:text-white dark:bg-gray-800 dark:text-brand-400 dark:group-hover:bg-brand-500 dark:group-hover:text-white mt-auto">
                                Lihat Rekapan
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'cetak'" x-cloak>
            <div class="rounded-3xl border border-dashed border-gray-300 bg-white p-6 lg:p-8 dark:border-gray-700 dark:bg-gray-900 shadow-sm">
                <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">Unduh profil dan KTA Anda dalam format PDF.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="{{ route('users.dashboard.profil.cetak') }}"
                        class="group relative flex flex-col items-center justify-center overflow-hidden rounded-3xl border border-dashed border-gray-300 bg-white p-8 text-center transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-500/10 hover:border-brand-300 dark:border-gray-700 dark:bg-gray-800/20 dark:hover:border-brand-700">
                        <div class="mb-5 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <h5 class="mb-2 text-lg font-bold text-gray-800 dark:text-white/90">Unduh Profil</h5>
                        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">Simpan PDF profil lengkap dan rekap aktivitas singkat.</p>
                        <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white dark:bg-blue-700/10 dark:text-blue-400 dark:group-hover:bg-blue-600 mt-auto">
                            Unduh PDF
                        </span>
                    </a>

                    <a href="{{ route('users.dashboard.kta.cetak') }}"
                        class="group relative flex flex-col items-center justify-center overflow-hidden rounded-3xl border border-dashed border-gray-300 bg-white p-8 text-center transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-500/10 hover:border-emerald-300 dark:border-gray-700 dark:bg-gray-800/20 dark:hover:border-emerald-700">
                        <div class="mb-5 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18M3 12h18M6 16.5h.008" />
                            </svg>
                        </div>
                        <h5 class="mb-2 text-lg font-bold text-gray-800 dark:text-white/90">Unduh KTA</h5>
                        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">Cetak Kartu Tanda Anggota resmi (PDF) untuk identitas anggota.</p>
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white dark:bg-emerald-700/10 dark:text-emerald-400 dark:group-hover:bg-emerald-600 mt-auto">
                            Unduh PDF
                        </span>
                    </a>
                </div>
            </div>
        </div>
        <!-- Confirm Daftar Modal -->
        <div x-show="confirmOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-black/40" @click="confirmOpen = false"></div>
            <div class="relative z-10 w-full max-w-lg rounded-2xl bg-white p-6 shadow-lg">
                <h4 class="text-lg font-semibold text-gray-800">Konfirmasi Pendaftaran</h4>
                <p class="mt-2 text-sm text-gray-600">Anda akan mendaftar pada kegiatan: <strong
                        x-text="confirmKegiatanName"></strong></p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="confirmOpen = false"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm">Batal</button>
                    <button type="button" @click="submitDaftar()" :disabled="isSubmitting"
                        class="rounded-lg inline-flex items-center gap-2 bg-brand-500 px-4 py-2 text-sm text-white disabled:opacity-60">
                        <svg x-show="isSubmitting" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                                class="opacity-25"></circle>
                            <path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" class="opacity-75"></path>
                        </svg>
                        <span x-text="isSubmitting ? 'Mengirim...' : 'Konfirmasi'"></span>
                    </button>
                </div>
            </div>
        </div>

        <form id="confirm-daftar-form" method="POST" class="hidden">
            {{ csrf_field() }}
        </form>
        <!-- Toast -->
        <div x-show="toastOpen" x-cloak class="fixed right-6 bottom-6 z-50">
            <div class="rounded-lg bg-gray-800 px-4 py-3 text-white shadow-lg">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    <div>
                        <p class="text-sm" x-text="toastMessage"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Alpine.js: dashboard tabs + confirm modal state
        document.addEventListener('alpine:init', () => {
            Alpine.data('dashboardTabs', () => ({
                activeTab: 'profil',
                kegiatanBaru: @json(($kegiatanItems ?? collect())->where('created_at', '>=', now()->subDay())->count() ?? 0),
                confirmOpen: false,
                confirmKegiatanId: null,
                confirmKegiatanName: '',
                isSubmitting: false,
                toastOpen: false,
                toastMessage: '',
                openConfirm(id, name) {
                    this.confirmKegiatanId = id;
                    this.confirmKegiatanName = name;
                    this.confirmOpen = true;
                },
                submitDaftar() {
                    const form = document.getElementById('confirm-daftar-form');
                    if (!form || this.isSubmitting) return;
                    this.isSubmitting = true;
                    this.toastMessage = 'Mengirim pendaftaran...';
                    this.toastOpen = true;
                    form.action = `/users/kegiatan/${this.confirmKegiatanId}/daftar`;
                    // slight delay to allow UI update
                    setTimeout(() => form.submit(), 150);
                }
            }));
        });
    </script>
@endsection
