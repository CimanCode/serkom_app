@extends('layouts.app')

@section('title', $berita->title)

@section('content')

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                <div class="mb-4">

                    <a href="{{ route('berita') }}" class="text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke berita
                    </a>

                </div>


                <article>

                    <h1 class="fw-bold mb-3">
                        {{ $berita->title }}
                    </h1>


                    <div class="text-muted mb-4">

                        <i class="bi bi-calendar3 me-1"></i>

                        {{ $berita->published_at?->translatedFormat('d F Y') }}

                        @if ($berita->author)
                            <span class="mx-2">•</span>

                            <i class="bi bi-person me-1"></i>

                            {{ $berita->author }}
                        @endif

                    </div>


                    @if ($berita->thumbnail)
                        <img src="{{ asset('storage/' . $berita->thumbnail) }}" class="img-fluid rounded-4 w-100 mb-4"
                            style="max-height:500px;object-fit:cover" alt="{{ $berita->title }}">
                    @endif


                    @if ($berita->excerpt)
                        <div class="lead mb-4">
                            {{ $berita->excerpt }}
                        </div>
                    @endif


                    <div class="news-content" style="line-height:1.9">

                        {!! nl2br(e($berita->content)) !!}

                    </div>

                </article>

            </div>

        </div>

    </div>

@endsection
