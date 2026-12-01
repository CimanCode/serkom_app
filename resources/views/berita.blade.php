@extends('layouts.app')

@section('title', 'Berita Sekolah')

@section('content')

    <div class="container py-5">

        <div class="text-center mb-5">

            <span class="badge bg-primary-subtle text-primary mb-2">
                INFORMASI TERBARU
            </span>

            <h1 class="fw-bold">
                Berita Sekolah
            </h1>

            <p class="text-muted">
                Informasi dan kegiatan terbaru dari sekolah.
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


        <div class="d-flex justify-content-center mt-5">

            {{ $news->links('pagination::bootstrap-5') }}

        </div>

    </div>

@endsection
