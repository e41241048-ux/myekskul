@extends('landingpage.partials.main')
@section('title', $kegiatan->nama . ' - Kegiatan')
@section('content')
    <section class="page-title">
        <div class="container">
            <h1>{{ $kegiatan->nama }}</h1>
            <div class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('kegiatan.index') }}">Daftar Kegiatan</a></li>
                    <li>{{ $kegiatan->nama }}</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="service-details section">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="service-box">
                        <h4>Deskripsi Kegiatan</h4>
                        @if ($kegiatan->keterangan)
                            <p>{!! nl2br(e($kegiatan->keterangan)) !!}</p>
                        @else
                            <p>Belum ada deskripsi kegiatan yang tersedia.</p>
                        @endif
                    </div>

                    <div class="service-box">
                        <h4>Jadwal & Lokasi</h4>
                        <ul>
                            <li>
                                <i class="bi bi-calendar-event"></i>
                                Tanggal: {{ $kegiatan->tanggalmulai ? $kegiatan->tanggalmulai->format('d M Y') : '-' }}
                                @if ($kegiatan->tanggalselesai)
                                    &ndash; {{ $kegiatan->tanggalselesai->format('d M Y') }}
                                @endif
                            </li>
                            <li>
                                <i class="bi bi-geo-alt"></i>
                                Lokasi: {{ $kegiatan->lokasi ?: 'Lokasi menyesuaikan' }}
                            </li>
                            <li>
                                <i class="bi bi-people"></i>
                                Organisasi: {{ $kegiatan->organisasi->nama ?? 'Organisasi' }}
                            </li>
                            <li>
                                <i class="bi bi-check-circle"></i>
                                Status: {{ $kegiatan->status_label }}
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="service-box">
                        <h4>Informasi Singkat</h4>
                        <p class="mb-2">Pantau agenda dan pastikan kamu hadir tepat waktu.</p>
                        <span class="badge text-bg-light">{{ $kegiatan->status_label }}</span>
                    </div>

                    <div class="services-list mt-4">
                        <a href="{{ route('kegiatan.index') }}" class="active">
                            <i class="bi bi-arrow-left"></i> Kembali ke daftar kegiatan
                        </a>
                        <a href="{{ route('home') }}">
                            <i class="bi bi-house"></i> Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
