@extends('layouts.app')

@section('title', 'Beranda - SMK Nusantara')

@section('content')

    {{-- HERO --}}

    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3">

                        SEKOLAH UNGGULAN

                    </span>

                    <h1>

                        Membangun
                        <span class="text-gradient">
                            Generasi Unggul
                        </span>
                        Masa Depan

                    </h1>

                    <p class="lead text-secondary mt-4">

                        Selamat datang di website resmi
                        SMK Nusantara. Kami berkomitmen
                        memberikan pendidikan berkualitas
                        untuk menghasilkan lulusan yang
                        kompeten dan berkarakter.

                    </p>

                    <div class="mt-4">

                        <a href="{{ route('profil') }}" class="btn btn-primary btn-lg rounded-pill px-4 me-2">

                            Tentang Sekolah

                        </a>

                        <a href="{{ route('berita') }}" class="btn btn-outline-primary btn-lg rounded-pill px-4">

                            Berita Terbaru

                        </a>

                    </div>

                </div>

                <div class="col-lg-6 text-center">

                    <img src="{{ asset('assets/img/hero-image.webp') }}" class="img-fluid hero-image" alt="Sekolah">

                </div>

            </div>

        </div>

    </section>


    {{-- STATISTIK --}}

    <section class="py-5">

        <div class="container">

            <div class="row g-4">

                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-icon mb-3">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <h2 class="fw-bold">
                            850+
                        </h2>

                        <p class="text-secondary mb-0">
                            Siswa Aktif
                        </p>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-icon mb-3">
                            <i class="bi bi-person-workspace"></i>
                        </div>

                        <h2 class="fw-bold">
                            65+
                        </h2>

                        <p class="text-secondary mb-0">
                            Guru & Staff
                        </p>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-icon mb-3">
                            <i class="bi bi-trophy-fill"></i>
                        </div>

                        <h2 class="fw-bold">
                            30+
                        </h2>

                        <p class="text-secondary mb-0">
                            Prestasi
                        </p>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-icon mb-3">
                            <i class="bi bi-stars"></i>
                        </div>

                        <h2 class="fw-bold">
                            15+
                        </h2>

                        <p class="text-secondary mb-0">
                            Ekstrakurikuler
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- SAMBUTAN --}}

    <section class="section bg-white">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-5">

                    <img src="{{ asset('assets/img/hero-image.webp') }}" class="img-fluid rounded-4" alt="Kepala Sekolah">

                </div>

                <div class="col-lg-7">

                    <span class="text-primary fw-semibold">
                        SAMBUTAN
                    </span>

                    <h2 class="section-title mt-2">

                        Selamat Datang di
                        SMK Nusantara

                    </h2>

                    <p class="text-secondary">

                        Assalamu'alaikum Warahmatullahi
                        Wabarakatuh.

                    </p>

                    <p class="text-secondary">

                        Website ini menjadi media informasi
                        sekolah sekaligus sarana komunikasi
                        antara sekolah, siswa, orang tua,
                        alumni dan masyarakat.

                    </p>

                    <p class="text-secondary">

                        Kami terus berkomitmen untuk
                        meningkatkan kualitas pendidikan,
                        membangun karakter peserta didik
                        serta mengembangkan kompetensi
                        sesuai kebutuhan dunia industri.

                    </p>

                    <h6 class="fw-bold mt-4">
                        Dr. Ahmad Hidayat, M.Pd.
                    </h6>

                    <small class="text-secondary">
                        Kepala Sekolah
                    </small>

                </div>

            </div>

        </div>

    </section>


    {{-- BERITA --}}

    <section class="section">

        <div class="container">

            <div class="text-center mb-5">

                <span class="text-primary fw-semibold">
                    INFORMASI TERBARU
                </span>

                <h2 class="section-title">
                    Berita & Kegiatan Sekolah
                </h2>

                <p class="section-subtitle">

                    Informasi terbaru seputar kegiatan,
                    prestasi dan aktivitas sekolah.

                </p>

            </div>


            <div class="row g-4">

                @forelse($news as $item)
                    <div class="col-md-6 col-lg-4">

                        <article class="card h-100 border-0 shadow-sm">

                            @if ($item->thumbnail)
                                <img src="{{ asset('storage/' . $item->thumbnail) }}" class="card-img-top"
                                    style="height:220px;object-fit:cover" alt="{{ $item->title }}">
                            @endif


                            <div class="card-body d-flex flex-column">

                                <div class="small text-muted mb-2">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $item->published_at?->translatedFormat('d F Y') }}

                                </div>


                                <h5 class="fw-bold">
                                    {{ $item->title }}
                                </h5>


                                <p class="text-muted">

                                    {{ $item->excerpt ?: Str::limit(strip_tags($item->content), 120) }}

                                </p>


                                <div class="mt-auto">

                                    <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-outline-primary">
                                        Baca Selengkapnya
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="text-center py-5">

                            <i class="bi bi-newspaper fs-1 text-muted"></i>

                            <h5 class="mt-3">
                                Belum ada berita
                            </h5>

                            <p class="text-muted">
                                Informasi terbaru akan ditampilkan di sini.
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </section>


    {{-- GALERI --}}

    <section class="section bg-white">

        <div class="container">

            <div class="text-center mb-5">

                <span class="text-primary fw-semibold">
                    DOKUMENTASI
                </span>

                <h2 class="section-title">
                    Galeri Kegiatan
                </h2>

            </div>


            <div class="row g-3">

                @forelse($galleries as $gallery)
                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="card border-0 shadow-sm overflow-hidden h-100">

                            <img src="{{ asset('storage/' . $gallery->image) }}" class="card-img-top"
                                style="height:220px;object-fit:cover" alt="{{ $gallery->title }}">

                            <div class="card-body">

                                <h6 class="fw-bold mb-1">
                                    {{ $gallery->title }}
                                </h6>

                                @if ($gallery->description)
                                    <p class="text-muted small mb-0">
                                        {{ Str::limit($gallery->description, 80) }}
                                    </p>
                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="text-center py-5">

                            <i class="bi bi-images fs-1 text-muted"></i>

                            <h5 class="mt-3">
                                Belum ada foto
                            </h5>

                            <p class="text-muted">
                                Dokumentasi kegiatan sekolah akan ditampilkan di sini.
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </section>


    {{-- CTA --}}

    <section class="section">

        <div class="container">

            <div class="bg-primary text-white rounded-4 p-5 text-center">

                <h2 class="fw-bold">
                    Bergabung Bersama Kami
                </h2>

                <p class="mb-4">

                    Jadilah bagian dari generasi unggul
                    SMK Nusantara.

                </p>

                <a href="#" class="btn btn-light rounded-pill px-4">

                    Informasi PPDB

                </a>

            </div>

        </div>

    </section>

@endsection
