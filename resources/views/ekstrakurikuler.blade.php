@extends('layouts.app')

@section('title', 'Ekstrakurikuler')

@section('content')

    <section class="py-5 bg-white">

        <div class="container text-center">

            <h1 class="fw-bold">
                Ekstrakurikuler
            </h1>

            <p class="text-secondary">
                Kembangkan minat, bakat dan potensi siswa
            </p>

        </div>

    </section>


    <section class="section">

        <div class="container">

            <div class="row g-4">

                @foreach ([['icon' => 'bi-code-slash', 'nama' => 'Coding Club'], ['icon' => 'bi-router-fill', 'nama' => 'Networking Club'], ['icon' => 'bi-trophy-fill', 'nama' => 'Olahraga'], ['icon' => 'bi-music-note-beamed', 'nama' => 'Seni Musik'], ['icon' => 'bi-camera-fill', 'nama' => 'Fotografi'], ['icon' => 'bi-flag-fill', 'nama' => 'Pramuka'], ['icon' => 'bi-people-fill', 'nama' => 'PMR'], ['icon' => 'bi-mic-fill', 'nama' => 'Public Speaking']] as $item)
                    <div class="col-md-3">

                        <div class="stat-card text-center h-100">

                            <div class="stat-icon mx-auto mb-4">

                                <i class="bi {{ $item['icon'] }}"></i>

                            </div>

                            <h5 class="fw-bold">
                                {{ $item['nama'] }}
                            </h5>

                            <p class="text-secondary">

                                Kegiatan pengembangan
                                minat dan bakat siswa.

                            </p>

                            <a href="#" class="btn btn-outline-primary rounded-pill">

                                Lihat Detail

                            </a>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

    </section>

@endsection
