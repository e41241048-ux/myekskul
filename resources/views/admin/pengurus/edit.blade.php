@extends('panels.app')
@section('title', 'Edit Pengurus')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Pengurus" />

    <div class="space-y-6">
        <x-common.component-card title="Form Edit Pengurus">
            <form method="POST" action="{{ route('adminpengurus.update') }}" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="id" value="{{ $pengurus->id }}" />

                <div>
                    <input type="hidden" name="anggota_id" value="{{ old('anggota_id', $pengurus->anggota_id) }}" />
                    <label for="anggota_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Anggota
                    </label>
                    <div class="relative z-20 bg-transparent">
                        <select id="anggota_id" name="anggota_id"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" disabled>
                            <option value="" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Pilih anggota</option>
                            @foreach ($anggota as $item)
                                <option value="{{ $item->id }}" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400"
                                    @selected((string) old('anggota_id', $pengurus->anggota_id) === (string) $item->id)>
                                    {{ $item->nta }} - {{ $item->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        <span
                            class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Data pengurus (nama, gender, email, telepon) akan otomatis diambil dari data anggota.</p>
                    @error('anggota_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <input type="hidden" name="position" value="{{ old('position', $pengurus->position) }}" />
                    <label for="position" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jabatan
                    </label>
                    <div class="relative z-20 bg-transparent">
                        <select id="position" name="position"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" disabled>
                            <option value="" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">Pilih jabatan</option>
                            <option value="Ketua" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400" @selected(old('position', $pengurus->position) === 'Ketua')>Ketua</option>
                            <option value="Bendahara" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400" @selected(old('position', $pengurus->position) === 'Bendahara')>Bendahara</option>
                            <option value="Sekretaris" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400" @selected(old('position', $pengurus->position) === 'Sekretaris')>Sekretaris</option>
                        </select>
                        <span
                            class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </div>
                    @error('position')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                @if(!empty($menuKeyOptions))
                <div>
                    <div class="flex items-center justify-between">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Hak Akses Menu (opsional)</label>
                        <label class="text-sm text-gray-600 dark:text-gray-400">
                            <input id="select_all_menu" type="checkbox" class="mr-2" /> Pilih semua
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($menuKeyOptions as $menuKey)
                            @php
                                $label = match($menuKey) {
                                    'dataanggota' => 'Data Anggota',
                                    'administrasi' => 'Administrasi',
                                    'keuangan' => 'Keuangan',
                                    'kegiatan' => 'Kegiatan',
                                    default => ucwords(str_replace('.', ' ', $menuKey)),
                                };
                                
                                $checked = false;
                                $oldMenuKeys = old('menu_key');

                                if ($oldMenuKeys !== null) {
                                    // If old input exists, check against the submitted group keys
                                    $checked = in_array($menuKey, $oldMenuKeys);
                                } else {
                                    // Otherwise, check against the database values (individual keys)
                                    // We need to determine if all sub-keys of this group are present in $selectedMenuKeys
                                    if (isset($groupToKeys[$menuKey])) {
                                        $allSubKeysSelected = true;
                                        foreach ($groupToKeys[$menuKey] as $subKey) {
                                            // Assuming MenuKeyHelper::normalize is available and used consistently
                                            if (!in_array(\App\Helpers\MenuKeyHelper::normalize($subKey), $selectedMenuKeys ?? [])) {
                                                $allSubKeysSelected = false;
                                                break;
                                            }
                                        }
                                        $checked = $allSubKeysSelected;
                                    }
                                }
                            @endphp
                            <label class="flex items-center gap-3 rounded-lg border border-gray-200 dark:border-gray-700 p-3 cursor-pointer hover:shadow-sm">
                                <input type="checkbox" name="menu_key[]" value="{{ $menuKey }}" class="menu-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" @checked($checked) />
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('menu_key')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Hak akses ini menentukan fitur Admin yang muncul dan bisa diakses di area Users (/users/kelola).</p>
                </div>
                @endif

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" size="sm" variant="primary">Simpan</x-ui.button>

                    <a href="{{ route('adminpengurus') }}"
                        class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-4 py-3 text-sm bg-white text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/[0.03] dark:hover:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </x-common.component-card>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select_all_menu');
            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    document.querySelectorAll('.menu-checkbox').forEach(cb => cb.checked = selectAll.checked);
                });
            }
        });
    </script>
@endsection
