@extends('layouts.app')

@section('title', 'Galeri Sekolah')

@section('content')

    <div class="container py-5">

        <div class="text-center mb-5">

            <span class="badge bg-primary-subtle text-primary mb-2">
                DOKUMENTASI
            </span>

            <h1 class="fw-bold">
                Galeri Sekolah
            </h1>

            <p class="text-muted">
                Dokumentasi kegiatan dan aktivitas sekolah.
            </p>

        </div>


        <div class="row g-4">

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


        <div class="d-flex justify-content-center mt-5">

            {{ $galleries->links('pagination::bootstrap-5') }}

        </div>

    </div>

@endsection
