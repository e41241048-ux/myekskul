@extends('admin.partials.fullscreen-layout')
@section('Register')
@section('content')
    <div class="relative z-1 min-h-screen bg-white dark:bg-slate-950">
        <div class="relative flex min-h-screen w-full flex-col justify-center overflow-hidden pb-10 sm:p-0 lg:flex-row">
            
            <div class="relative z-10 flex w-full flex-1 flex-col bg-white px-4 lg:w-1/2 lg:px-0 dark:bg-slate-950">
                
                <div class="pointer-events-none absolute inset-0">
                    <div class="absolute -left-16 -top-24 h-80 w-80 rounded-full bg-gradient-to-br from-amber-200/40 via-rose-200/30 to-sky-200/20 blur-3xl dark:from-amber-400/10 dark:via-rose-400/10 dark:to-sky-400/10"></div>
                    <div class="absolute -bottom-24 -right-10 h-96 w-96 rounded-full bg-gradient-to-br from-sky-200/40 via-emerald-200/30 to-amber-200/20 blur-3xl dark:from-sky-400/10 dark:via-emerald-400/10 dark:to-amber-400/10"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(15,23,42,0.02),_transparent_60%)] dark:bg-[radial-gradient(circle_at_top,_rgba(148,163,184,0.05),_transparent_60%)]"></div>
                </div>

                <div class="relative z-10 mx-auto w-full max-w-md pt-8 sm:pt-10">
                    <a href="{{ route('login') }}" class="inline-flex items-center text-sm text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="mr-2 stroke-current" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="none">
                            <path d="M12.7083 5L7.5 10.2083L12.7083 15.4167" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Kembali ke Login
                    </a>
                </div>

                <div class="relative z-10 mx-auto mt-6 flex w-full max-w-md flex-1 flex-col justify-center">
                    
                    <div class="rounded-2xl border border-gray-100 bg-white/95 p-6 shadow-2xl shadow-slate-200/50 backdrop-blur-md sm:p-8 dark:border-white/5 dark:bg-[#0f172a]/90 dark:shadow-black/50">
                        <div class="mb-6">
                            <p class="text-xs font-bold uppercase tracking-[0.25em] text-gray-400 dark:text-slate-400">
                                MyEkskul
                            </p>
                            <h1 class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl dark:text-white">
                                DAFTAR AKUN
                            </h1>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="space-y-4"> @if ($errors->any())
                                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-200">
                                        <ul class="list-inside list-disc">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                        Nama Lengkap<span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                                        placeholder="Masukkan Nama Lengkap" required autofocus
                                        class="h-11 w-full rounded-xl border border-gray-200 bg-transparent px-4 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-amber-400 focus:outline-none focus:ring-4 focus:ring-amber-400/20 dark:border-slate-700 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-amber-500" />
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                        Email<span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        placeholder="Masukkan Email" required
                                        class="h-11 w-full rounded-xl border border-gray-200 bg-transparent px-4 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-amber-400 focus:outline-none focus:ring-4 focus:ring-amber-400/20 dark:border-slate-700 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-amber-500" />
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                        Password<span class="text-red-500">*</span>
                                    </label>
                                    <div x-data="{ showPassword: false }" class="relative">
                                        <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                            placeholder="Buat Password" required autocomplete="new-password"
                                            class="h-11 w-full rounded-xl border border-gray-200 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-amber-400 focus:outline-none focus:ring-4 focus:ring-amber-400/20 dark:border-slate-700 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-amber-500" />
                                        
                                        <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300">
                                            <svg x-show="!showPassword" class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" clip-rule="evenodd" d="M10.0002 13.8619C7.23361 13.8619 4.86803 12.1372 3.92328 9.70241C4.86804 7.26761 7.23361 5.54297 10.0002 5.54297C12.7667 5.54297 15.1323 7.26762 16.0771 9.70243C15.1323 12.1372 12.7667 13.8619 10.0002 13.8619ZM10.0002 4.04297C6.48191 4.04297 3.49489 6.30917 2.4155 9.4593C2.3615 9.61687 2.3615 9.78794 2.41549 9.94552C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C13.5184 15.3619 16.5055 13.0957 17.5849 9.94555C17.6389 9.78797 17.6389 9.6169 17.5849 9.45932C16.5055 6.30919 13.5184 4.04297 10.0002 4.04297ZM9.99151 7.84413C8.96527 7.84413 8.13333 8.67606 8.13333 9.70231C8.13333 10.7286 8.96527 11.5605 9.99151 11.5605H10.0064C11.0326 11.5605 11.8646 10.7286 11.8646 9.70231C11.8646 8.67606 11.0326 7.84413 10.0064 7.84413H9.99151Z"/></svg>
                                            <svg x-show="showPassword" x-cloak class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.63803 3.57709C4.34513 3.2842 3.87026 3.2842 3.57737 3.57709C3.28447 3.86999 3.28447 4.34486 3.57737 4.63775L4.85323 5.91362C3.74609 6.84199 2.89363 8.06395 2.4155 9.45936C2.3615 9.61694 2.3615 9.78801 2.41549 9.94558C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C11.255 15.3619 12.4422 15.0737 13.4994 14.5598L15.3625 16.4229C15.6554 16.7158 16.1302 16.7158 16.4231 16.4229C16.716 16.13 16.716 15.6551 16.4231 15.3622L4.63803 3.57709ZM12.3608 13.4212L10.4475 11.5079C10.3061 11.5423 10.1584 11.5606 10.0064 11.5606H9.99151C8.96527 11.5606 8.13333 10.7286 8.13333 9.70237C8.13333 9.5461 8.15262 9.39434 8.18895 9.24933L5.91885 6.97923C5.03505 7.69015 4.34057 8.62704 3.92328 9.70247C4.86803 12.1373 7.23361 13.8619 10.0002 13.8619C10.8326 13.8619 11.6287 13.7058 12.3608 13.4212ZM16.0771 9.70249C15.7843 10.4569 15.3552 11.1432 14.8199 11.7311L15.8813 12.7925C16.6329 11.9813 17.2187 11.0143 17.5849 9.94561C17.6389 9.78803 17.6389 9.61696 17.5849 9.45938C16.5055 6.30925 13.5184 4.04303 10.0002 4.04303C9.13525 4.04303 8.30244 4.17999 7.52218 4.43338L8.75139 5.66259C9.1556 5.58413 9.57311 5.54303 10.0002 5.54303C12.7667 5.54303 15.1323 7.26768 16.0771 9.70249Z"/></svg>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                        Konfirmasi Password<span class="text-red-500">*</span>
                                    </label>
                                    <div x-data="{ showConfirmPassword: false }" class="relative">
                                        <input :type="showConfirmPassword ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                                            placeholder="Ulangi Password" required autocomplete="new-password"
                                            class="h-11 w-full rounded-xl border border-gray-200 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-amber-400 focus:outline-none focus:ring-4 focus:ring-amber-400/20 dark:border-slate-700 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-amber-500" />
                                        
                                        <button type="button" @click="showConfirmPassword = !showConfirmPassword" tabindex="-1"
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:text-slate-500 dark:hover:text-slate-300">
                                            <svg x-show="!showConfirmPassword" class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" clip-rule="evenodd" d="M10.0002 13.8619C7.23361 13.8619 4.86803 12.1372 3.92328 9.70241C4.86804 7.26761 7.23361 5.54297 10.0002 5.54297C12.7667 5.54297 15.1323 7.26762 16.0771 9.70243C15.1323 12.1372 12.7667 13.8619 10.0002 13.8619ZM10.0002 4.04297C6.48191 4.04297 3.49489 6.30917 2.4155 9.4593C2.3615 9.61687 2.3615 9.78794 2.41549 9.94552C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C13.5184 15.3619 16.5055 13.0957 17.5849 9.94555C17.6389 9.78797 17.6389 9.6169 17.5849 9.45932C16.5055 6.30919 13.5184 4.04297 10.0002 4.04297ZM9.99151 7.84413C8.96527 7.84413 8.13333 8.67606 8.13333 9.70231C8.13333 10.7286 8.96527 11.5605 9.99151 11.5605H10.0064C11.0326 11.5605 11.8646 10.7286 11.8646 9.70231C11.8646 8.67606 11.0326 7.84413 10.0064 7.84413H9.99151Z"/></svg>
                                            <svg x-show="showConfirmPassword" x-cloak class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.63803 3.57709C4.34513 3.2842 3.87026 3.2842 3.57737 3.57709C3.28447 3.86999 3.28447 4.34486 3.57737 4.63775L4.85323 5.91362C3.74609 6.84199 2.89363 8.06395 2.4155 9.45936C2.3615 9.61694 2.3615 9.78801 2.41549 9.94558C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C11.255 15.3619 12.4422 15.0737 13.4994 14.5598L15.3625 16.4229C15.6554 16.7158 16.1302 16.7158 16.4231 16.4229C16.716 16.13 16.716 15.6551 16.4231 15.3622L4.63803 3.57709ZM12.3608 13.4212L10.4475 11.5079C10.3061 11.5423 10.1584 11.5606 10.0064 11.5606H9.99151C8.96527 11.5606 8.13333 10.7286 8.13333 9.70237C8.13333 9.5461 8.15262 9.39434 8.18895 9.24933L5.91885 6.97923C5.03505 7.69015 4.34057 8.62704 3.92328 9.70247C4.86803 12.1373 7.23361 13.8619 10.0002 13.8619C10.8326 13.8619 11.6287 13.7058 12.3608 13.4212ZM16.0771 9.70249C15.7843 10.4569 15.3552 11.1432 14.8199 11.7311L15.8813 12.7925C16.6329 11.9813 17.2187 11.0143 17.5849 9.94561C17.6389 9.78803 17.6389 9.61696 17.5849 9.45938C16.5055 6.30925 13.5184 4.04303 10.0002 4.04303C9.13525 4.04303 8.30244 4.17999 7.52218 4.43338L8.75139 5.66259C9.1556 5.58413 9.57311 5.54303 10.0002 5.54303C12.7667 5.54303 15.1323 7.26768 16.0771 9.70249Z"/></svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex items-center pt-1">
                                    <label class="flex cursor-pointer items-start text-xs text-gray-600 select-none dark:text-gray-300">
                                        <input type="checkbox" name="terms" required class="mr-2 mt-0.5 h-4 w-4 rounded border-gray-300 text-amber-500 focus:ring-amber-500 dark:border-slate-600 dark:bg-slate-800 dark:checked:bg-amber-500" />
                                        <span>Saya setuju dengan <a href="#" class="text-amber-500 hover:underline dark:text-amber-400">Syarat & Ketentuan</a> serta <a href="#" class="text-amber-500 hover:underline dark:text-amber-400">Kebijakan Privasi</a> MyEkskul.</span>
                                    </label>
                                </div>

                                <div class="pt-3">
                                    <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-orange-500 to-rose-500 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/30 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-orange-500/40">
                                        Daftar Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="mt-6 text-center sm:text-center pb-6">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-medium text-yellow-500 transition-colors hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300">Sign In</a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="relative hidden w-full items-center lg:grid lg:w-1/2">
                <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-[#0a1128] to-slate-950"></div>
                
                <div class="absolute inset-0 opacity-30">
                    <div class="absolute left-10 top-16 h-40 w-40 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-sm"></div>
                    <div class="absolute right-16 top-28 h-56 w-56 rounded-full border border-white/10 bg-white/5 backdrop-blur-sm"></div>
                    <div class="absolute bottom-20 left-24 h-44 w-44 rotate-12 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-sm"></div>
                </div>
                
                <div class="relative z-10 flex h-full items-center justify-center px-10">
                    <div class="max-w-md space-y-6 text-white">
                        <a href="/" class="inline-flex items-center gap-3 transition-opacity hover:opacity-80">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-lg font-semibold backdrop-blur-md">M</span>
                            <span class="text-lg font-semibold tracking-wide">MyEkskul</span>
                        </a>
                        <h2 class="text-3xl font-semibold leading-tight text-white/90">
                            Pusat aktivitas organisasi dalam satu dashboard modern.
                        </h2>
                        <p class="text-sm leading-relaxed text-white/60">
                            Kelola data anggota, inventaris, keuangan, hingga arsip kegiatan dengan tampilan yang rapi dan fokus.
                        </p>
                        <div class="grid grid-cols-2 gap-4 pt-2 text-xs text-white/70">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-md">
                                <p class="text-xl font-bold text-white">48+</p>
                                <p class="mt-1">Template laporan</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-md">
                                <p class="text-xl font-bold text-white">24/7</p>
                                <p class="mt-1">Monitoring kegiatan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="fixed bottom-6 right-6 z-50">
                <button class="inline-flex size-12 items-center justify-center rounded-full bg-slate-800 text-white shadow-lg transition hover:-translate-y-0.5 dark:bg-white dark:text-slate-900" @click.prevent="$store.theme.toggle()">
                    <svg class="hidden h-5 w-5 fill-current dark:block" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.99998 1.5415C10.4142 1.5415 10.75 1.87729 10.75 2.2915V3.5415C10.75 3.95572 10.4142 4.2915 9.99998 4.2915C9.58577 4.2915 9.24998 3.95572 9.24998 3.5415V2.2915C9.24998 1.87729 9.58577 1.5415 9.99998 1.5415ZM10.0009 6.79327C8.22978 6.79327 6.79402 8.22904 6.79402 10.0001C6.79402 11.7712 8.22978 13.207 10.0009 13.207C11.772 13.207 13.2078 11.7712 13.2078 10.0001C13.2078 8.22904 11.772 6.79327 10.0009 6.79327ZM5.29402 10.0001C5.29402 7.40061 7.40135 5.29327 10.0009 5.29327C12.6004 5.29327 14.7078 7.40061 14.7078 10.0001C14.7078 12.5997 12.6004 14.707 10.0009 14.707C7.40135 14.707 5.29402 12.5997 5.29402 10.0001ZM15.9813 5.08035C16.2742 4.78746 16.2742 4.31258 15.9813 4.01969C15.6884 3.7268 15.2135 3.7268 14.9207 4.01969L14.0368 4.90357C13.7439 5.19647 13.7439 5.67134 14.0368 5.96423C14.3297 6.25713 14.8045 6.25713 15.0974 5.96423L15.9813 5.08035ZM18.4577 10.0001C18.4577 10.4143 18.1219 10.7501 17.7077 10.7501H16.4577C16.0435 10.7501 15.7077 10.4143 15.7077 10.0001C15.7077 9.58592 16.0435 9.25013 16.4577 9.25013H17.7077C18.1219 9.25013 18.4577 9.58592 18.4577 10.0001ZM14.9207 15.9806C15.2135 16.2735 15.6884 16.2735 15.9813 15.9806C16.2742 15.6877 16.2742 15.2128 15.9813 14.9199L15.0974 14.036C14.8045 13.7431 14.3297 13.7431 14.0368 14.036C13.7439 14.3289 13.7439 14.8038 14.0368 15.0967L14.9207 15.9806ZM9.99998 15.7088C10.4142 15.7088 10.75 16.0445 10.75 16.4588V17.7088C10.75 18.123 10.4142 18.4588 9.99998 18.4588C9.58577 18.4588 9.24998 18.123 9.24998 17.7088V16.4588C9.24998 16.0445 9.58577 15.7088 9.99998 15.7088ZM5.96356 15.0972C6.25646 14.8043 6.25646 14.3295 5.96356 14.0366C5.67067 13.7437 5.1958 13.7437 4.9029 14.0366L4.01902 14.9204C3.72613 15.2133 3.72613 15.6882 4.01902 15.9811C4.31191 16.274 4.78679 16.274 5.07968 15.9811L5.96356 15.0972ZM4.29224 10.0001C4.29224 10.4143 3.95645 10.7501 3.54224 10.7501H2.29224C1.87802 10.7501 1.54224 10.4143 1.54224 10.0001C1.54224 9.58592 1.87802 9.25013 2.29224 9.25013H3.54224C3.95645 9.25013 4.29224 9.58592 4.29224 10.0001ZM4.9029 5.9637C5.1958 6.25659 5.67067 6.25659 5.96356 5.9637C6.25646 5.6708 6.25646 5.19593 5.96356 4.90303L5.07968 4.01915C4.78679 3.72626 4.31191 3.72626 4.01902 4.01915C3.72613 4.31204 3.72613 4.78692 4.01902 5.07981L4.9029 5.9637Z" fill="" /></svg>
                    <svg class="h-5 w-5 fill-current dark:hidden" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.4547 11.97L18.1799 12.1611C18.265 11.8383 18.1265 11.4982 17.8401 11.3266C17.5538 11.1551 17.1885 11.1934 16.944 11.4207L17.4547 11.97ZM8.0306 2.5459L8.57989 3.05657C8.80718 2.81209 8.84554 2.44682 8.67398 2.16046C8.50243 1.8741 8.16227 1.73559 7.83948 1.82066L8.0306 2.5459ZM12.9154 13.0035C9.64678 13.0035 6.99707 10.3538 6.99707 7.08524H5.49707C5.49707 11.1823 8.81835 14.5035 12.9154 14.5035V13.0035ZM16.944 11.4207C15.8869 12.4035 14.4721 13.0035 12.9154 13.0035V14.5035C14.8657 14.5035 16.6418 13.7499 17.9654 12.5193L16.944 11.4207ZM16.7295 11.7789C15.9437 14.7607 13.2277 16.9586 10.0003 16.9586V18.4586C13.9257 18.4586 17.2249 15.7853 18.1799 12.1611L16.7295 11.7789ZM10.0003 16.9586C6.15734 16.9586 3.04199 13.8433 3.04199 10.0003H1.54199C1.54199 14.6717 5.32892 18.4586 10.0003 18.4586V16.9586ZM3.04199 10.0003C3.04199 6.77289 5.23988 4.05695 8.22173 3.27114L7.83948 1.82066C4.21532 2.77574 1.54199 6.07486 1.54199 10.0003H3.04199ZM6.99707 7.08524C6.99707 5.52854 7.5971 4.11366 8.57989 3.05657L7.48132 2.03522C6.25073 3.35885 5.49707 5.13487 5.49707 7.08524H6.99707Z" fill="" /></svg>
                </button>
            </div>
        </div>
    </div>
@endsection