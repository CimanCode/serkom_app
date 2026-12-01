<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Admin Panel')
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .sidebar {
            min-height: 100vh;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            background: #0d6efd;
            z-index: 1000;
        }

        .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            color: white;
            font-size: 20px;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, .8);
            padding: 12px 24px;
            border-radius: 0;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, .15);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 30px;
        }

        .content-wrapper {
            padding: 30px;
        }

        .card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .04);
        }

        .table img {
            object-fit: cover;
        }

        @media (max-width: 991px) {
            .sidebar {
                width: 70px;
            }

            .sidebar-brand {
                justify-content: center;
                padding: 0;
                font-size: 0;
            }

            .sidebar-brand i {
                font-size: 24px;
            }

            .sidebar .nav-link {
                text-align: center;
                padding: 14px 0;
            }

            .sidebar .nav-link i {
                margin: 0;
                font-size: 20px;
            }

            .sidebar .nav-link span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="sidebar">

        <div class="sidebar-brand">
            <i class="bi bi-mortarboard-fill me-2"></i>
            <span>Admin Sekolah</span>
        </div>

        <nav class="nav flex-column">

            <a href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.berita.index') }}"
                class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <i class="bi bi-newspaper"></i>
                <span>Berita</span>
            </a>

            <a href="{{ route('admin.galeri.index') }}"
                class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i>
                <span>Galeri</span>
            </a>

            <hr class="border-light opacity-25">

            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <i class="bi bi-globe"></i>
                <span>Lihat Website</span>
            </a>

        </nav>

    </div>


    <div class="main-content">

        <div class="topbar">

            <div>
                <h5 class="mb-0">
                    @yield('page-title', 'Dashboard')
                </h5>
            </div>

            <div class="ms-auto">
                <span class="text-muted">
                    <i class="bi bi-person-circle"></i>
                    Administrator
                </span>
            </div>

        </div>


        <main class="content-wrapper">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </main>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>
