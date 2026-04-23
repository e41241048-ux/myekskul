@extends('landingpage.partials.main')
@section('title', ($ekskul->profil?->nama ?? $ekskul->nama) . ' - Ekstrakurikuler')
@section('content')
    <section class="page-title">
        <div class="container">
            <h1>{{ $ekskul->profil?->nama ?? $ekskul->nama }}</h1>
            <div class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('ekskul.index') }}">Daftar Ekstrakurikuler</a></li>
                    <li>{{ $ekskul->profil?->nama ?? $ekskul->nama }}</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="service-details section">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="service-box">
                        <h4>Profil Ekstrakurikuler</h4>
                        <ul>
                            <li>
                                <i class="bi bi-tag"></i>
                                Nama: {{ $ekskul->profil?->nama ?? $ekskul->nama }}
                            </li>
                            <li>
                                <i class="bi bi-geo-alt"></i>
                                Alamat: {{ $ekskul->profil?->alamat ?: 'Alamat belum tersedia.' }}
                            </li>
                            <li>
                                <i class="bi bi-envelope"></i>
                                Email: {{ $ekskul->profil?->email ?: '-' }}
                            </li>
                            <li>
                                <i class="bi bi-whatsapp"></i>
                                WhatsApp: {{ $ekskul->profil?->no_wa ?: '-' }}
                            </li>
                        </ul>
                    </div>

                    <div class="service-box">
                        <h4>Informasi Tambahan</h4>
                        <p>Untuk informasi pendaftaran dan jadwal latihan, silakan hubungi kontak yang tertera di atas.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="service-box text-center">
                        <div class="d-flex align-items-center justify-content-center rounded bg-light mx-auto mb-3"
                            style="width: 140px; height: 140px;">
                            @if (!empty($ekskul->profil?->foto_path))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($ekskul->profil->foto_path) }}"
                                    alt="Logo {{ $ekskul->profil?->nama ?? $ekskul->nama }}"
                                    class="w-100 h-100 rounded object-fit-cover">
                            @else
                                <i class="bi bi-collection" style="font-size: 48px;"></i>
                            @endif
                        </div>
                        <h4 class="mb-1">{{ $ekskul->profil?->nama ?? $ekskul->nama }}</h4>
                        <p class="mb-0">Ekstrakurikuler</p>
                    </div>

                    <div class="services-list mt-4">
                        <a href="{{ route('ekskul.index') }}" class="active">
                            <i class="bi bi-arrow-left"></i> Kembali ke daftar ekstrakurikuler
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
