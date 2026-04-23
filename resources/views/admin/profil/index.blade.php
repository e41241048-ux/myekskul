@extends('admin.partials.app')
@section('title', 'Profil')
@section('content')
    @php
        $user = auth()->user();

        $pageTitle = 'Profil Organisasi';
        $isOrganisasiProfile = true;
        $displayName = $profil->nama ?: 'Nama organisasi belum diisi';
        $displayEmail = $profil->email ?: ($user?->email ?? '-');
        $avatarUrl = $profil->foto_path ? asset('storage/' . $profil->foto_path) : '/images/logo/icon-myekskul.png';

        $firstCardTitle = 'Data Organisasi';
        $firstFormAction = route('admin.profil.update');

        $passwordCardTitle = 'Ubah Password Admin';
        $passwordFormAction = route('admin.profil.password');
    @endphp

    <x-common.page-breadcrumb :pageTitle="$pageTitle" />

    <div class="space-y-6">
        @if (session('success'))
            <div class="rounded-2xl border border-success-200 bg-success-50 p-4 text-sm text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
            <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">{{ $firstCardTitle }}</h3>

            <form
                method="POST"
                action="{{ $firstFormAction }}"
                enctype="multipart/form-data"
                class="space-y-5"
                x-data="{ showFotoTooLarge: @js($errors->has('foto')), fotoErrorMessage: @js($errors->first('foto') ?? ''), onFotoChange(e) { const f = e.target.files && e.target.files[0]; if (!f) return; const max = 2 * 1024 * 1024; if (f.size > max) { this.fotoErrorMessage = 'Ukuran file terlalu besar (maks 2MB). Pilih file lain.'; this.showFotoTooLarge = true; e.target.value = ''; } else { this.fotoErrorMessage = ''; this.showFotoTooLarge = false; } }, init() { if (this.showFotoTooLarge) { window.dispatchEvent(new Event('open-foto-too-large-modal')); } this.$watch('showFotoTooLarge', value => { if (value) { window.dispatchEvent(new Event('open-foto-too-large-modal')); } }); } }"
            >
                @csrf

                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 overflow-hidden rounded-full border border-gray-200 dark:border-gray-800">
                            <img
                                src="{{ $avatarUrl }}"
                                alt="Foto Profil"
                                class="h-full w-full object-cover"
                            />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $displayName }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ $displayEmail }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div class="lg:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nama Organisasi
                        </label>
                        <input
                            type="text"
                            value="{{ $profil->nama ?: 'Nama organisasi belum diisi' }}"
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white/60"
                            readonly
                            disabled
                        />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Email
                        </label>
                        <input
                            type="text"
                            value="{{ $profil->email ?: (auth()->user()?->email ?? '-') }}"
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white/60"
                            readonly
                            disabled
                        />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            No HP / WhatsApp
                        </label>
                        <input
                            type="text"
                            name="no_wa"
                            value="{{ old('no_wa', $profil->no_wa) }}"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                            placeholder="08xxxxxxxxxx"
                        />
                        @error('no_wa')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Alamat
                        </label>
                        <textarea
                            name="alamat"
                            rows="4"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                            placeholder="Masukkan alamat"
                        >{{ old('alamat', $profil->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Foto Profil
                        </label>
                        <input
                            type="file"
                            name="foto"
                            accept="image/*"
                            @change="onFotoChange($event)"
                            class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 dark:text-gray-300 dark:file:bg-white/5 dark:file:text-white/90 dark:hover:file:bg-white/10"
                        />
                        @error('foto')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Maks 2MB (JPG/PNG).</p>
                    </div>
                    <!-- Inline modal for foto-too-large message. Kept inside form's Alpine scope so it can read fotoErrorMessage. -->
                    <div x-show="showFotoTooLarge" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-5">
                        <div @click="showFotoTooLarge = false" class="fixed inset-0 h-full w-full bg-gray-400/30 backdrop-blur-[40px]" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

                        <div @click.stop class="relative w-full max-w-md rounded-3xl bg-white dark:bg-gray-900 shadow-2xl p-5">
                            <button @click="showFotoTooLarge = false" class="absolute right-3 top-3 z-50 flex h-9.5 w-9.5 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.04289 16.5413C5.65237 16.9318 5.65237 17.565 6.04289 17.9555C6.43342 18.346 7.06658 18.346 7.45711 17.9555L11.9987 13.4139L16.5408 17.956C16.9313 18.3466 17.5645 18.3466 17.955 17.956C18.3455 17.5655 18.3455 16.9323 17.955 16.5418L13.4129 11.9997L17.955 7.4576C18.3455 7.06707 18.3455 6.43391 17.955 6.04338C17.5645 5.65286 16.9313 5.65286 16.5408 6.04338L11.9987 10.5855L7.45711 6.0439C7.06658 5.65338 6.43342 5.65338 6.04289 6.0439C5.65237 6.43442 5.65237 7.06759 6.04289 7.45811L10.5845 11.9997L6.04289 16.5413Z" fill="currentColor"/></svg>
                            </button>

                            <div class="p-2 sm:p-3">
                                <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Ukuran file terlalu besar</h4>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400"><span x-text="fotoErrorMessage"></span></p>

                                <div class="mt-6 flex justify-end">
                                    <x-ui.button type="button" size="sm" variant="primary" @click="showFotoTooLarge = false">OK</x-ui.button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button
                        type="submit"
                        class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6">
            <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">{{ $passwordCardTitle }}</h3>

            @if (session('success_account'))
                <div class="mb-5 rounded-2xl border border-success-200 bg-success-50 p-4 text-sm text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-200">
                    {{ session('success_account') }}
                </div>
            @endif

            <form method="POST" action="{{ $passwordFormAction }}" class="space-y-5">
                @csrf

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama <span class="text-error-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama"
                        required
                    />
                    @error('name')
                        <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Password Lama
                    </label>
                    <input
                        type="password"
                        name="current_password"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        placeholder="Masukkan password lama"
                    />
                    @error('current_password')
                        <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Password Baru
                        </label>
                        <input
                            type="password"
                            name="password"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                            placeholder="Minimal 8 karakter"
                        />
                        @error('password')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                            placeholder="Ulangi password baru"
                        />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button
                        type="submit"
                        class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
