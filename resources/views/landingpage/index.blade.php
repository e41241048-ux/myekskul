@extends('landingpage.partials.main')
@section('title', 'MyEkskul')
@section('content')
    <section id="beranda" class="hero section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content" data-aos="fade-up" data-aos-delay="200">

                        <div class="company-badge mb-4">
                            <i class="bi bi-mortarboard-fill me-2"></i>
                            <span class="badge-text" data-badge-text="Portal Resmi Ekstrakurikuler">Portal Resmi
                                Ekstrakurikuler</span>
                        </div>

                        <h1 class="mb-4">
                            Kembangkan Potensi <br>
                            Minat & Bakat <br>
                            <span class="accent-text">Bersama Kami</span>
                        </h1>

                        <p class="mb-4 mb-md-5">
                            Wadah terbaik bagi para siswa untuk mengeksplorasi kemampuan, melatih jiwa kepemimpinan,
                            dan mengukir prestasi di luar jam pelajaran akademik. Temukan passion-mu sekarang!
                        </p>

                        <div class="hero-buttons">
                            <a href="{{ route('login') }}" class="btn btn-primary me-0 me-sm-2 mx-1">Daftar</a>
                            <a href="{{ route('cari-anggota') }}" class="btn btn-link mt-2 mt-sm-0">
                                <i class="bi bi-search me-1"></i>
                                Cari Anggota
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
                        <img src="assets/img/myekskul2.png" alt="Ilustrasi Ekstrakurikuler" class="img-fluid">
                    </div>
                </div>
            </div>

            <div class="row stats-row gy-4 mt-5 justify-content-center" data-aos="fade-up" data-aos-delay="500">

                <div class="col-lg-4 col-md-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-content">
                            <h4>{{ number_format($jumlahAnggota ?? 0, 0, ',', '.') }}+</h4>
                            <p class="mb-0">Total Peserta</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="stat-content">
                            <h4>{{ number_format($jumlahOrganisasi ?? 0, 0, ',', '.') }}</h4>
                            <p class="mb-0">Total Organisasi</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div class="stat-content">
                            <h4>{{ number_format($jumlahKegiatan ?? 0, 0, ',', '.') }}+</h4>
                            <p class="mb-0">Total Kegiatan</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section id="ekskul" class="services section light-background">

        <div class="container section-title" data-aos="fade-up">
            <h2>Ekstrakurikuler</h2>
            <p>Wadah bagi para siswa untuk mengembangkan minat, bakat, dan potensi diri di luar jam pelajaran
                akademik.</p>
        </div>
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-4 stagger-group" data-stagger="ekskul">
                @forelse($ekskulList as $ekskul)
                    <div class="col-lg-6">
                        <div class="service-card d-flex h-100 stagger-item">
                            <div class="icon flex-shrink-0">
                                @if (!empty($ekskul->profil?->foto_path))
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($ekskul->profil->foto_path) }}"
                                        alt="Logo {{ $ekskul->profil?->nama ?? $ekskul->nama }}"
                                        class="w-100 h-100 rounded object-fit-cover">
                                @else
                                    <i class="bi bi-collection"></i>
                                @endif
                            </div>
                            <div>
                                <h3>{{ $ekskul->profil?->nama ?? $ekskul->nama }}</h3>
                                <p>{{ $ekskul->profil?->alamat ?: 'Alamat belum tersedia.' }}</p>
                                <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                                    <span><i class="bi bi-envelope me-1"></i>{{ $ekskul->profil?->email ?: '-' }}</span>
                                    <span><i class="bi bi-whatsapp me-1"></i>{{ $ekskul->profil?->no_wa ?: '-' }}</span>
                                </div>
                                <a href="{{ route('ekskul.detail', $ekskul->id) }}" class="read-more">
                                    Profil <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center mb-0">
                            Belum ada ekstrakurikuler yang ditampilkan saat ini.
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('ekskul.index') }}" class="btn btn-primary">Lihat semua ekstrakurikuler</a>
            </div>

        </div>

    </section>

    <section id="kegiatan" class="services section">

        <div class="container section-title" data-aos="fade-up">
            <h2>Daftar Kegiatan</h2>
            <p>Agenda terbaru dan kegiatan ekstrakurikuler yang bisa kamu ikuti.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-4 stagger-group" data-stagger="kegiatan">
                @forelse($agendaKegiatan as $kegiatan)
                    <div class="col-lg-6">
                        <div class="service-card d-flex h-100 stagger-item">
                            <div class="icon flex-shrink-0">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <h3 class="mb-0">{{ $kegiatan->nama }}</h3>
                                    @if ($kegiatan->tanggalmulai)
                                        <span class="badge text-bg-light">{{ $kegiatan->status_label }}</span>
                                    @endif
                                </div>
                                <p class="mb-2">
                                    <i class="bi bi-clock me-2"></i>
                                    {{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d M Y') : '-' }}
                                    @if ($kegiatan->tanggalselesai)
                                        &ndash; {{ $kegiatan->tanggalselesai->format('d M Y') }}
                                    @endif
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    {{ $kegiatan->lokasi ?: 'Lokasi menyesuaikan' }}
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-people me-2"></i>
                                    {{ $kegiatan->organisasi->nama ?? 'Organisasi' }}
                                </p>
                                <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="read-more mt-3">
                                    Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center mb-0">
                            Belum ada kegiatan yang ditampilkan saat ini.
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('kegiatan.index') }}" class="btn btn-primary">Lihat semua kegiatan</a>
            </div>
        </div>

    </section>

    <!-- Faq Section -->
    <section class="faq-9 faq section light-background" id="faq">

        <div class="container">
            <div class="row">

                <div class="col-lg-5" data-aos="fade-up">
                    <h2 class="faq-title">Punya Pertanyaan? Cek FAQ Kami</h2>
                    <p class="faq-description">Temukan jawaban cepat untuk pertanyaan umum seputar pendaftaran,
                        jadwal kegiatan, dan keanggotaan ekstrakurikuler di portal kami.</p>
                    <div class="faq-arrow d-none d-lg-block" data-aos="fade-up" data-aos-delay="200">
                        <svg class="faq-arrow" width="200" height="211" viewBox="0 0 200 211" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M198.804 194.488C189.279 189.596 179.529 185.52 169.407 182.07L169.384 182.049C169.227 181.994 169.07 181.939 168.912 181.884C166.669 181.139 165.906 184.546 167.669 185.615C174.053 189.473 182.761 191.837 189.146 195.695C156.603 195.912 119.781 196.591 91.266 179.049C62.5221 161.368 48.1094 130.695 56.934 98.891C84.5539 98.7247 112.556 84.0176 129.508 62.667C136.396 53.9724 146.193 35.1448 129.773 30.2717C114.292 25.6624 93.7109 41.8875 83.1971 51.3147C70.1109 63.039 59.63 78.433 54.2039 95.0087C52.1221 94.9842 50.0776 94.8683 48.0703 94.6608C30.1803 92.8027 11.2197 83.6338 5.44902 65.1074C-1.88449 41.5699 14.4994 19.0183 27.9202 1.56641C28.6411 0.625793 27.2862 -0.561638 26.5419 0.358501C13.4588 16.4098 -0.221091 34.5242 0.896608 56.5659C1.8218 74.6941 14.221 87.9401 30.4121 94.2058C37.7076 97.0203 45.3454 98.5003 53.0334 98.8449C47.8679 117.532 49.2961 137.487 60.7729 155.283C87.7615 197.081 139.616 201.147 184.786 201.155L174.332 206.827C172.119 208.033 174.345 211.287 176.537 210.105C182.06 207.125 187.582 204.122 193.084 201.144C193.346 201.147 195.161 199.887 195.423 199.868C197.08 198.548 193.084 201.144 195.528 199.81C196.688 199.192 197.846 198.552 199.006 197.935C200.397 197.167 200.007 195.087 198.804 194.488ZM60.8213 88.0427C67.6894 72.648 78.8538 59.1566 92.1207 49.0388C98.8475 43.9065 106.334 39.2953 114.188 36.1439C117.295 34.8947 120.798 33.6609 124.168 33.635C134.365 33.5511 136.354 42.9911 132.638 51.031C120.47 77.4222 86.8639 93.9837 58.0983 94.9666C58.8971 92.6666 59.783 90.3603 60.8213 88.0427Z"
                                fill="currentColor"></path>
                        </svg>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="300">
                    <div class="faq-container stagger-group" data-stagger="faq">

                        <div class="faq-item faq-active stagger-item">
                            <h3>Bagaimana cara mendaftar menjadi anggota ekstrakurikuler?</h3>
                            <div class="faq-content">
                                <p>Anda dapat mendaftar secara online melalui portal ini. Cukup klik tombol "Login
                                    Member", masuk menggunakan akun siswa Anda, lalu pilih ekstrakurikuler yang
                                    diminati pada menu pendaftaran yang tersedia.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>
                        <div class="faq-item stagger-item">
                            <h3>Apakah saya boleh mengikuti lebih dari satu ekstrakurikuler?</h3>
                            <div class="faq-content">
                                <p>Tentu saja boleh! Siswa diperbolehkan mengikuti maksimal 2 (dua) ekstrakurikuler
                                    sekaligus, dengan syarat jadwal kegiatan keduanya tidak saling bentrok dan tidak
                                    mengganggu waktu belajar akademik Anda.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>
                        <div class="faq-item stagger-item">
                            <h3>Bagaimana cara mengecek Nomor Tanda Anggota (NTA) saya?</h3>
                            <div class="faq-content">
                                <p>NTA Anda akan otomatis diterbitkan setelah pendaftaran disetujui. Anda dapat
                                    mengeceknya dengan menggunakan fitur "Cari Anggota" di halaman utama portal ini,
                                    atau dengan melihat langsung pada halaman profil dashboard Anda.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>
                        <div class="faq-item stagger-item">
                            <h3>Apakah ada biaya pendaftaran untuk ikut organisasi/ekskul?</h3>
                            <div class="faq-content">
                                <p>Secara umum, pihak sekolah tidak memungut biaya pendaftaran. Namun, untuk
                                    beberapa ekstrakurikuler tertentu, mungkin ada kesepakatan iuran kas bulanan
                                    antar anggota untuk membiayai keperluan operasional atau perlengkapan khusus.
                                </p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>
                        <div class="faq-item stagger-item">
                            <h3>Bagaimana jika saya ingin berhenti atau pindah ekstrakurikuler?</h3>
                            <div class="faq-content">
                                <p>Perpindahan atau pengunduran diri dari ekstrakurikuler idealnya dilakukan pada
                                    masa awal semester. Anda diwajibkan untuk melapor kepada Pembina Ekstrakurikuler
                                    terkait dan mengajukan permohonan melalui sistem portal.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>
                        <div class="faq-item stagger-item">
                            <h3>Di mana saya bisa melihat jadwal kegiatan rutin mingguan?</h3>
                            <div class="faq-content">
                                <p>Seluruh jadwal kegiatan ekstrakurikuler akan terus diperbarui dan dapat Anda
                                    pantau langsung melalui menu "Jadwal Kegiatan" di dalam dashboard portal setelah
                                    Anda resmi berstatus sebagai anggota aktif.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Call To Action 2 Section -->
    <section id="call-to-action-2" class="call-to-action-2 section dark-background">

        <div class="container">
            <div class="row justify-content-center align-items-center" data-aos="zoom-in" data-aos-delay="100">

                <div class="col-xl-3 col-lg-4 text-center mb-4 mb-lg-0">
                    <img src="{{ asset('images/logo/cartun.png') }}" alt="Maskot Organisasi" class="img-fluid"
                        style="max-height: 250px; filter: drop-shadow(0px 0px 15px rgba(255,255,255,0.2));">
                </div>

                <div class="col-xl-7 col-lg-8">
                    <div class="text-center text-lg-start">
                        <h3>Siap Berkontribusi untuk Sekolah?</h3>
                        <p>Jangan lewatkan kesempatan untuk mengasah jiwa kepemimpinanmu. Jadilah bagian dari
                            penggerak perubahan dan ciptakan momen tak terlupakan di masa sekolah bersama kami!</p>
                        <a class="cta-btn" href="#">Daftar Sekarang</a>
                    </div>
                </div>

            </div>
        </div>

    </section><!-- /Call To Action 2 Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section light-background">

        <div class="container section-title" data-aos="fade-up">
            <h2>Kontak Kami</h2>
            <p>Punya pertanyaan seputar organisasi atau pendaftaran? Jangan ragu untuk menghubungi kami!</p>
        </div>
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <div class="info-box" data-aos="fade-up" data-aos-delay="200">

                        <div class="text mb-4">
                            <h3 class="mt-2">Hubungi Admin</h3>
                        </div>

                        <div class="info-item" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon-box">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="content">
                                <h4>Lokasi Sekretariat</h4>
                                <p>Gedung Kesiswaan Lt. 1</p>
                                <p>Simulasi</p>
                            </div>
                        </div>

                        <div class="info-item" data-aos="fade-up" data-aos-delay="400">
                            <div class="icon-box">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="content">
                                <h4>WhatsApp</h4>
                                <p>083119897273</p>
                            </div>
                        </div>

                        <div class="info-item" data-aos="fade-up" data-aos-delay="500">
                            <div class="icon-box">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="content">
                                <h4>Email Resmi</h4>
                                <p>sahrilwfc@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-form" data-aos="fade-up" data-aos-delay="300">
                        <h3>Kirim Pesan</h3>
                        <p>Isi formulir di bawah ini, tim kami akan segera merespons pesanmu.</p>

                        <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up"
                            data-aos-delay="200">
                            <div class="row gy-4">

                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Nama Lengkap"
                                        required="">
                                </div>

                                <div class="col-md-6 ">
                                    <input type="email" class="form-control" name="email" placeholder="Email Aktif"
                                        required="">
                                </div>

                                <div class="col-12">
                                    <input type="text" class="form-control" name="subject"
                                        placeholder="Subjek (Contoh: Tanya Pendaftaran)" required="">
                                </div>

                                <div class="col-12">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Tuliskan pesanmu di sini..."
                                        required=""></textarea>
                                </div>

                                <div class="col-12 text-center">
                                    <div class="loading">Memuat...</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Pesanmu telah terkirim. Terima kasih!</div>

                                    <button type="submit" class="btn btn-primary"
                                        style="background-color: #0d6efd; color: white; padding: 10px 30px; border-radius: 5px;">Kirim
                                        Pesan</button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>

        </div>

    </section><!-- /Contact Section -->
@endsection
