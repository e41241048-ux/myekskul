@extends('landingpage.partials.main')
@section('title', 'Daftar Ekstrakurikuler')
@section('content')
    <section class="page-title">
        <div class="container">
            <h1>Daftar Ekstrakurikuler</h1>
            <div class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li>Daftar Ekstrakurikuler</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="services section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Profil Ekstrakurikuler</h2>
            <p>Kenali setiap organisasi dan temukan ekstrakurikuler yang paling sesuai dengan minatmu.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-4 stagger-group" data-stagger="ekskul-list">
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
        </div>
    </section>
@endsection
