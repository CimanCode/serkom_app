@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

    <div class="dropdown">

        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
            {{ auth()->user()->name }}
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit" class="dropdown-item text-danger">
                        Logout
                    </button>

                </form>

            </li>

        </ul>

    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <p class="text-muted mb-1">
                                Total Berita
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $totalNews }}
                            </h2>
                        </div>

                        <div class="fs-1 text-primary">
                            <i class="bi bi-newspaper"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <p class="text-muted mb-1">
                                Berita Published
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $publishedNews }}
                            </h2>
                        </div>

                        <div class="fs-1 text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <p class="text-muted mb-1">
                                Total Galeri
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $totalGallery }}
                            </h2>
                        </div>

                        <div class="fs-1 text-info">
                            <i class="bi bi-images"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <p class="text-muted mb-1">
                                Galeri Aktif
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $activeGallery }}
                            </h2>
                        </div>

                        <div class="fs-1 text-warning">
                            <i class="bi bi-eye"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>


    <div class="row g-4 mt-2">

        <div class="col-md-6">

            <div class="card">

                <div class="card-body">

                    <h5 class="fw-bold">
                        <i class="bi bi-newspaper me-2"></i>
                        Kelola Berita
                    </h5>

                    <p class="text-muted">
                        Tambahkan berita terbaru mengenai kegiatan
                        dan informasi sekolah.
                    </p>

                    <a href="{{ route('admin.berita.index') }}" class="btn btn-primary">
                        Kelola Berita
                    </a>

                </div>

            </div>

        </div>


        <div class="col-md-6">

            <div class="card">

                <div class="card-body">

                    <h5 class="fw-bold">
                        <i class="bi bi-images me-2"></i>
                        Kelola Galeri
                    </h5>

                    <p class="text-muted">
                        Kelola dokumentasi foto kegiatan sekolah.
                    </p>

                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-primary">
                        Kelola Galeri
                    </a>

                </div>

            </div>

        </div>

    </div>

@endsection
