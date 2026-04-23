@extends('landingpage.partials.main')
@section('title', 'Cari Anggota')
@section('content')
    <section class="page-title">
        <div class="container">
            <h1>Cari Anggota</h1>
            <div class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li>Cari Anggota</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section light-background">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="service-card h-100">
                        <h3 class="mb-3">Form Pencarian</h3>
                        <p class="mb-4">Masukkan NTA dan tanggal lahir untuk melihat data anggota.</p>

                        <form action="{{ route('cari-anggota') }}" method="get" class="row g-3">
                            <div class="col-12">
                                <label class="form-label">NTA</label>
                                <input type="text" name="nta" value="{{ $filterNta ?? '' }}" class="form-control"
                                    placeholder="Contoh: 00123" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" value="{{ $filterTanggalLahir ?? '' }}"
                                    class="form-control" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">Cari Anggota</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="service-card h-100">
                        <h3 class="mb-3">Hasil Pencarian</h3>

                        @if (!empty($pencarianPesan))
                            <div class="alert alert-light border">{{ $pencarianPesan }}</div>
                        @endif

                        @if ($pencarianAktif && $pencarianAnggota->isNotEmpty())
                            <div class="row g-3">
                                @foreach ($pencarianAnggota as $anggota)
                                    <div class="col-12">
                                        <div class="border rounded-3 p-3 bg-white">
                                            <div class="d-flex flex-column flex-md-row gap-3">
                                                <div class="rounded-3 overflow-hidden bg-light flex-shrink-0"
                                                    style="width: 90px; height: 120px;">
                                                    @if (!empty($anggota->avatar_url))
                                                        <img src="{{ $anggota->avatar_url }}"
                                                            alt="Foto {{ $anggota->nama_lengkap ?? 'Anggota' }}"
                                                            class="w-100 h-100 object-fit-cover">
                                                    @else
                                                        <div
                                                            class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                            <i class="bi bi-person-bounding-box" style="font-size: 32px;"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                                        <div>
                                                            <h4 class="mb-1">{{ $anggota->nama_lengkap ?? '-' }}</h4>
                                                            <div class="text-muted small">NTA: {{ $anggota->nta ?? '-' }}</div>
                                                        </div>
                                                        <span class="badge text-bg-light align-self-start">
                                                            {{ $anggota->organisasi->nama ?? 'Organisasi' }}
                                                        </span>
                                                    </div>
                                                    <div class="mt-3 small text-muted">
                                                        <span class="me-3"><i class="bi bi-mortarboard"></i>
                                                            Kelas: {{ $anggota->kelas ?: '-' }}</span>
                                                        <span class="me-3"><i class="bi bi-calendar-event"></i>
                                                            Lahir: {{ $anggota->tanggal_lahir ? $anggota->tanggal_lahir->format('d M Y') : '-' }}</span>
                                                        <span><i class="bi bi-person"></i>
                                                            Gender: {{ $anggota->gender ?: '-' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($pencarianAktif && $pencarianAnggota->isEmpty() && empty($pencarianPesan))
                            <div class="alert alert-light border">Data tidak ditemukan.</div>
                        @else
                            <p class="text-muted mb-0">Belum ada pencarian. Silakan isi form di samping.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
