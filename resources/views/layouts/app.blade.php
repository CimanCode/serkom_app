<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Website Sekolah')
    </title>

    <meta name="description" content="Website resmi sekolah">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #222;
            background: #f8fafc;
        }

        .navbar {
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 800;
            color: #0d6efd !important;
        }

        .nav-link {
            font-weight: 500;
            color: #555;
            margin: 0 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #0d6efd !important;
        }

        .hero {
            min-height: 620px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(135deg,
                    #eef6ff 0%,
                    #ffffff 55%,
                    #f2f7ff 100%);
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.15;
        }

        .text-gradient {
            background: linear-gradient(90deg,
                    #0d6efd,
                    #4dabf7);

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-image {
            max-height: 450px;
            object-fit: contain;
        }

        .section {
            padding: 90px 0;
        }

        .section-title {
            font-weight: 800;
            margin-bottom: 15px;
        }

        .section-subtitle {
            color: #6c757d;
            max-width: 650px;
            margin: auto;
        }

        .stat-card {
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .06);
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-7px);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #eaf3ff;
            color: #0d6efd;
            font-size: 25px;
        }

        .news-card {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .06);
            transition: .3s;
        }

        .news-card:hover {
            transform: translateY(-7px);
        }

        .news-card img {
            height: 220px;
            object-fit: cover;
        }

        .gallery-item {
            border-radius: 15px;
            overflow: hidden;
            height: 230px;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .4s;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .footer {
            background: #0b1b33;
            color: #fff;
            padding: 60px 0 25px;
        }

        .footer a {
            color: #adb5bd;
            text-decoration: none;
        }

        .footer a:hover {
            color: #fff;
        }

        @media(max-width: 768px) {

            .hero {
                text-align: center;
                padding: 80px 0;
            }

            .hero h1 {
                font-size: 2.3rem;
            }

            .hero-image {
                margin-top: 40px;
                max-height: 300px;
            }

        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">

                <div class="bg-white text-white rounded-3 p-2 me-2">
                    <img src="{{ asset('assets/img/logo/logosmkaf-removebg-preview.png') }}" alt=""
                        style="width: 40px;">
                </div>

                <span>SMK AL FALAH TANJUNGJAYA</span>

            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}"
                            href="{{ route('profil') }}">
                            Profil Sekolah
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ekstrakurikuler') ? 'active' : '' }}"
                            href="{{ route('ekstrakurikuler') }}">
                            Ekstrakurikuler
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('berita') ? 'active' : '' }}"
                            href="{{ route('berita') }}">
                            Berita
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}"
                            href="{{ route('galeri') }}">
                            Galeri
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
                            href="{{ route('kontak') }}">
                            Kontak
                        </a>
                    </li>

                </ul>

                <a href="#" class="btn btn-primary rounded-pill px-4 ms-lg-3">

                    PPDB

                </a>

            </div>

        </div>

    </nav>


    {{-- CONTENT --}}

    @yield('content')


    {{-- FOOTER --}}

    <footer class="footer">

        <div class="container">

            <div class="row g-5">

                <div class="col-lg-5">

                    <h4 class="fw-bold">
                        SMK NUSANTARA
                    </h4>

                    <p class="text-white-50 mt-3">

                        Membangun generasi unggul,
                        berkarakter, kompeten dan siap
                        menghadapi dunia kerja.

                    </p>

                </div>

                <div class="col-lg-3">

                    <h6 class="fw-bold mb-3">
                        Navigasi
                    </h6>

                    <div class="d-flex flex-column gap-2">

                        <a href="{{ route('home') }}">
                            Beranda
                        </a>

                        <a href="{{ route('profil') }}">
                            Profil Sekolah
                        </a>

                        <a href="{{ route('ekstrakurikuler') }}">
                            Ekstrakurikuler
                        </a>

                        <a href="{{ route('berita') }}">
                            Berita
                        </a>

                        <a href="{{ route('galeri') }}">
                            Galeri
                        </a>

                    </div>

                </div>

                <div class="col-lg-4">

                    <h6 class="fw-bold mb-3">
                        Kontak
                    </h6>

                    <p class="text-white-50 mb-2">
                        <i class="bi bi-geo-alt me-2"></i>
                        Jl. Pendidikan No. 1
                    </p>

                    <p class="text-white-50 mb-2">
                        <i class="bi bi-telephone me-2"></i>
                        (022) 123456
                    </p>

                    <p class="text-white-50">
                        <i class="bi bi-envelope me-2"></i>
                        info@sekolah.sch.id
                    </p>

                </div>

            </div>

            <hr class="border-secondary my-5">

            <div class="text-center text-white-50">

                &copy; {{ date('Y') }}
                SMK Nusantara.
                All Rights Reserved.

            </div>

        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>
