<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyEkskul - Portal Organisasi & Ekstrakurikuler Sekolah</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="antialiased bg-slate-50 text-slate-900 selection:bg-blue-100 selection:text-blue-700">

    <!-- Navbar -->
    <nav x-data="{ mobileMenuOpen: false, scrolled: false }"
        @scroll.window="scrolled = window.pageYOffset > 20"
        :class="scrolled ? 'bg-white/85 backdrop-blur-xl shadow-lg border-b border-slate-200/70' : 'bg-transparent'"
        class="fixed top-0 left-0 w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="#" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold shadow-lg shadow-blue-500/30">
                        M
                    </div>
                    <div>
                        <span class="block text-xl font-extrabold tracking-tight text-slate-900">MyEkskul</span>
                        <span class="block text-xs text-slate-500 -mt-1">Portal Organisasi Sekolah</span>
                    </div>
                </a>

                <!-- Desktop -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#organisasi" class="text-slate-600 hover:text-blue-600 font-medium transition">Organisasi</a>
                    <a href="#fitur" class="text-slate-600 hover:text-blue-600 font-medium transition">Fitur</a>
                    <a href="#tentang" class="text-slate-600 hover:text-blue-600 font-medium transition">Tentang</a>
                    <a href="#kontak" class="text-slate-600 hover:text-blue-600 font-medium transition">Kontak</a>

                    @auth
                        @php
                            $dashboardUrl = '/dashboard';
                            if(auth()->user()->role == 'superadmin') $dashboardUrl = route('superadmin.dashboard');
                            if(auth()->user()->role == 'admin') $dashboardUrl = route('admin.dashboard');
                            if(auth()->user()->role == 'user') $dashboardUrl = route('users.dashboard.index');
                        @endphp
                        <a href="{{ $dashboardUrl }}" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold hover:shadow-xl transition shadow-lg shadow-blue-500/30">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold hover:shadow-xl transition shadow-lg shadow-blue-500/30">
                            Masuk
                        </a>
                    @endauth
                </div>

                <!-- Mobile Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-slate-700">
                    <svg class="w-7 h-7" x-show="!mobileMenuOpen" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="w-7 h-7" x-show="mobileMenuOpen" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-cloak x-transition class="md:hidden bg-white/95 backdrop-blur-xl border-t border-slate-200 shadow-xl">
            <div class="px-4 py-5 space-y-2">
                <a href="#organisasi" class="block px-4 py-3 rounded-xl text-slate-700 hover:bg-slate-100">Organisasi</a>
                <a href="#fitur" class="block px-4 py-3 rounded-xl text-slate-700 hover:bg-slate-100">Fitur</a>
                <a href="#tentang" class="block px-4 py-3 rounded-xl text-slate-700 hover:bg-slate-100">Tentang</a>
                <a href="#kontak" class="block px-4 py-3 rounded-xl text-slate-700 hover:bg-slate-100">Kontak</a>
                @auth
                    <a href="{{ url('/') }}" class="block px-4 py-3 rounded-xl text-white bg-gradient-to-r from-blue-600 to-indigo-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-white bg-gradient-to-r from-blue-600 to-indigo-600">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="relative overflow-hidden pt-32 lg:pt-40 pb-24 lg:pb-32">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-indigo-50"></div>
        <div class="absolute -top-24 -left-20 w-72 h-72 bg-blue-300/30 rounded-full blur-3xl"></div>
        <div class="absolute top-10 right-0 w-96 h-96 bg-indigo-300/20 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-14 items-center">
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-blue-100 text-sm font-medium text-blue-700 mb-6">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        Website resmi organisasi & ekstrakurikuler sekolah
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 leading-tight">
                        Temukan
                        <span class="bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 bg-clip-text text-transparent">
                            Organisasi Sekolah
                        </span>
                        yang Sesuai dengan Minatmu
                    </h1>

                    <p class="mt-6 text-lg md:text-xl text-slate-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        MyEkskul adalah portal pusat informasi semua organisasi dan ekstrakurikuler di sekolah. Siswa dapat melihat profil organisasi, jumlah anggota, program kerja, serta melakukan pendaftaran secara online dengan mudah.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#organisasi"
                           class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold shadow-xl shadow-blue-500/30 hover:scale-[1.02] transition">
                            Jelajahi Organisasi
                        </a>

                        <a href="#fitur"
                           class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 transition font-semibold">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-6 max-w-xl mx-auto lg:mx-0">
                        <div>
                            <h3 class="text-2xl md:text-3xl font-extrabold text-slate-900">20+</h3>
                            <p class="text-sm text-slate-500 mt-1">Organisasi aktif</p>
                        </div>
                        <div>
                            <h3 class="text-2xl md:text-3xl font-extrabold text-slate-900">500+</h3>
                            <p class="text-sm text-slate-500 mt-1">Anggota terdaftar</p>
                        </div>
                        <div>
                            <h3 class="text-2xl md:text-3xl font-extrabold text-slate-900">Online</h3>
                            <p class="text-sm text-slate-500 mt-1">Pendaftaran mudah</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Card Preview -->
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-[2rem] blur-2xl opacity-20"></div>

                    <div class="relative bg-white rounded-[2rem] shadow-2xl border border-slate-200 overflow-hidden">
                        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-slate-900">Daftar Organisasi Sekolah</h3>
                                <p class="text-sm text-slate-500">Eksplorasi minat, bakat, dan komunitasmu</p>
                            </div>
                            <div class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                Aktif
                            </div>
                        </div>

                        <div class="p-5 space-y-4 bg-slate-50">
                            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900">OSIS</h4>
                                    <p class="text-sm text-slate-500">Kepemimpinan & organisasi sekolah</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-blue-600">48 Anggota</p>
                                    <p class="text-xs text-slate-400">Pendaftaran dibuka</p>
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900">Pramuka</h4>
                                    <p class="text-sm text-slate-500">Kemandirian & kedisiplinan</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-blue-600">72 Anggota</p>
                                    <p class="text-xs text-slate-400">Pendaftaran dibuka</p>
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900">PMR</h4>
                                    <p class="text-sm text-slate-500">Kesehatan & kepedulian sosial</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-blue-600">35 Anggota</p>
                                    <p class="text-xs text-slate-400">Pendaftaran dibuka</p>
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900">Klub IT</h4>
                                    <p class="text-sm text-slate-500">Teknologi & kreativitas digital</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-blue-600">27 Anggota</p>
                                    <p class="text-xs text-slate-400">Pendaftaran dibuka</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hidden sm:flex absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-xl border border-slate-100 px-5 py-4 items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900">Pendaftaran Online</p>
                            <p class="text-sm text-slate-500">Lebih praktis untuk semua siswa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Organisasi Preview -->
    <section id="organisasi" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-16">
                <span class="inline-block text-sm font-semibold tracking-widest text-blue-600 uppercase">Profil Organisasi</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-black tracking-tight text-slate-900">
                    Semua Organisasi dalam Satu Website
                </h2>
                <p class="mt-4 text-lg text-slate-600">
                    Setiap organisasi memiliki halaman profil yang berisi informasi lengkap untuk membantu siswa mengenal dan memilih kegiatan yang sesuai.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="rounded-3xl bg-slate-50 border border-slate-200 p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">🎯</div>
                    <h3 class="text-xl font-bold text-slate-900">OSIS</h3>
                    <p class="text-sm text-slate-500 mt-2">48 anggota</p>
                    <p class="text-slate-600 mt-4 text-sm leading-relaxed">Wadah kepemimpinan siswa untuk menjalankan program sekolah dan membangun karakter organisasi.</p>
                    <a href="#" class="inline-block mt-5 text-blue-600 font-semibold text-sm">Lihat profil →</a>
                </div>

                <div class="rounded-3xl bg-slate-50 border border-slate-200 p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">🏕️</div>
                    <h3 class="text-xl font-bold text-slate-900">Pramuka</h3>
                    <p class="text-sm text-slate-500 mt-2">72 anggota</p>
                    <p class="text-slate-600 mt-4 text-sm leading-relaxed">Melatih kemandirian, disiplin, kerja sama, dan semangat kebersamaan di lingkungan sekolah.</p>
                    <a href="#" class="inline-block mt-5 text-blue-600 font-semibold text-sm">Lihat profil →</a>
                </div>

                <div class="rounded-3xl bg-slate-50 border border-slate-200 p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">🚑</div>
                    <h3 class="text-xl font-bold text-slate-900">PMR</h3>
                    <p class="text-sm text-slate-500 mt-2">35 anggota</p>
                    <p class="text-slate-600 mt-4 text-sm leading-relaxed">Fokus pada kesehatan, pertolongan pertama, dan kegiatan kemanusiaan di sekolah maupun luar sekolah.</p>
                    <a href="#" class="inline-block mt-5 text-blue-600 font-semibold text-sm">Lihat profil →</a>
                </div>

                <div class="rounded-3xl bg-slate-50 border border-slate-200 p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">💻</div>
                    <h3 class="text-xl font-bold text-slate-900">Klub IT</h3>
                    <p class="text-sm text-slate-500 mt-2">27 anggota</p>
                    <p class="text-slate-600 mt-4 text-sm leading-relaxed">Tempat siswa belajar coding, desain, multimedia, dan teknologi digital yang relevan dengan masa kini.</p>
                    <a href="#" class="inline-block mt-5 text-blue-600 font-semibold text-sm">Lihat profil →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-16">
                <span class="inline-block text-sm font-semibold tracking-widest text-blue-600 uppercase">Fitur Website</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-black tracking-tight text-slate-900">
                    Bukan Sekadar Informasi, Tapi Juga Tempat Bergabung
                </h2>
                <p class="mt-4 text-lg text-slate-600">
                    MyEkskul memudahkan siswa mengenal organisasi, melihat statistik anggota, dan langsung melakukan pendaftaran online.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Profil Organisasi Lengkap</h3>
                    <p class="text-slate-600">Setiap organisasi memiliki halaman khusus yang menampilkan deskripsi, visi misi, kegiatan, pengurus, dan pembina.</p>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Jumlah Anggota</h3>
                    <p class="text-slate-600">Siswa dapat melihat jumlah anggota aktif di setiap organisasi sebagai informasi tambahan sebelum bergabung.</p>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Pendaftaran Online</h3>
                    <p class="text-slate-600">Proses pendaftaran dibuat lebih mudah, cepat, dan terpusat langsung melalui website MyEkskul.</p>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Informasi Kegiatan</h3>
                    <p class="text-slate-600">Website menampilkan agenda, kegiatan rutin, dan program unggulan dari masing-masing organisasi sekolah.</p>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Akses Terpusat</h3>
                    <p class="text-slate-600">Semua organisasi berada dalam satu platform sehingga siswa tidak perlu mencari informasi dari banyak sumber.</p>
                </div>

                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Mudah Digunakan</h3>
                    <p class="text-slate-600">Tampilan website dirancang sederhana, modern, dan ramah untuk digunakan oleh siswa, pembina, dan pengurus.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang -->
    <section id="tentang" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-14 items-center">
                <div>
                    <span class="text-sm font-semibold uppercase tracking-widest text-blue-600">Tentang MyEkskul</span>
                    <h2 class="mt-3 text-3xl md:text-4xl font-black tracking-tight text-slate-900">
                        Satu Portal untuk Semua Komunitas Sekolah
                    </h2>
                    <p class="mt-6 text-lg text-slate-600 leading-relaxed">
                        MyEkskul dibuat untuk menjadi pusat informasi resmi semua organisasi dan ekstrakurikuler di sekolah. Dengan website ini, siswa dapat lebih mudah mengenal kegiatan yang tersedia dan memilih organisasi yang paling sesuai dengan minat, bakat, dan tujuan pengembangan dirinya.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mt-0.5">✓</div>
                            <p class="text-slate-700">Memperkenalkan seluruh organisasi sekolah secara lebih terbuka dan menarik.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mt-0.5">✓</div>
                            <p class="text-slate-700">Mempermudah siswa menemukan kegiatan yang sesuai dengan minatnya.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mt-0.5">✓</div>
                            <p class="text-slate-700">Menyediakan jalur pendaftaran yang lebih praktis dan efisien.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-200">
                        <h3 class="font-bold text-slate-900 mb-2">Informasi Terbuka</h3>
                        <p class="text-sm text-slate-600">Semua siswa dapat melihat profil organisasi dan data pentingnya.</p>
                    </div>
                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-200 mt-8">
                        <h3 class="font-bold text-slate-900 mb-2">Mudah Dijelajahi</h3>
                        <p class="text-sm text-slate-600">Navigasi sederhana agar siswa cepat menemukan organisasi yang diminati.</p>
                    </div>
                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-200">
                        <h3 class="font-bold text-slate-900 mb-2">Mendukung Pendaftaran</h3>
                        <p class="text-sm text-slate-600">Sistem pendaftaran online terhubung langsung ke organisasi terkait.</p>
                    </div>
                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-200 mt-8">
                        <h3 class="font-bold text-slate-900 mb-2">Untuk Semua Organisasi</h3>
                        <p class="text-sm text-slate-600">Cocok untuk OSIS, Pramuka, PMR, Paskibra, Rohis, klub IT, seni, dan lainnya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-24 bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top_right,_white,_transparent_30%)]"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-5xl font-black text-white tracking-tight mb-6">
                Yuk, Temukan Organisasi Favoritmu
            </h2>
            <p class="text-lg md:text-xl text-blue-100 mb-10">
                Jelajahi semua organisasi sekolah, pelajari profilnya, lalu daftar secara online melalui MyEkskul.
            </p>
            <a href="#organisasi"
               class="inline-flex items-center px-10 py-4 rounded-full bg-white text-blue-700 font-bold shadow-2xl hover:scale-105 transition">
                Lihat Organisasi
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="bg-slate-950 text-slate-300 pt-16 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-10 mb-10">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold">M</div>
                        <div>
                            <h3 class="text-xl font-bold text-white">MyEkskul</h3>
                            <p class="text-xs text-slate-500">Portal Organisasi Sekolah</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                        Website pusat informasi dan pendaftaran organisasi sekolah untuk membantu siswa menemukan tempat terbaik dalam mengembangkan minat dan bakat.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-semibold tracking-widest uppercase text-white mb-4">Menu</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#organisasi" class="hover:text-blue-400 transition">Organisasi</a></li>
                        <li><a href="#fitur" class="hover:text-blue-400 transition">Fitur</a></li>
                        <li><a href="#tentang" class="hover:text-blue-400 transition">Tentang</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Masuk</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold tracking-widest uppercase text-white mb-4">Kontak</h4>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li>support@myekskul.com</li>
                        <li>Website resmi organisasi sekolah</li>
                        <li>Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} MyEkskul. All rights reserved.</p>
                <div class="flex gap-5">
                    <a href="#" class="hover:text-white transition">Privasi</a>
                    <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>