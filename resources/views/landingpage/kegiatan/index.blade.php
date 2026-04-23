@extends('landingpage.partials.main')
@section('title', 'Daftar Kegiatan')
@section('content')
    <section class="page-title">
        <div class="container">
            <h1>Daftar Kegiatan</h1>
            <div class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li>Daftar Kegiatan</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="services section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Agenda & Kegiatan</h2>
            <p>Informasi lengkap kegiatan ekstrakurikuler yang tersedia di sekolah.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-4 stagger-group" data-stagger="kegiatan-list">
                @forelse($kegiatanList as $kegiatan)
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
                                <p class="mb-3">
                                    <i class="bi bi-people me-2"></i>
                                    {{ $kegiatan->organisasi->nama ?? 'Organisasi' }}
                                </p>
                                <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="read-more">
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
        </div>
    </section>
@endsection
