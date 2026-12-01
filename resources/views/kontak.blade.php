@extends('layouts.app')

@section('title', 'Kontak Sekolah')

@section('content')

    <section class="py-5 bg-white">

        <div class="container text-center">

            <h1 class="fw-bold">
                Hubungi Kami
            </h1>

            <p class="text-secondary">
                Informasi kontak SMK Nusantara
            </p>

        </div>

    </section>


    <section class="section">

        <div class="container">

            <div class="row g-5">

                <div class="col-lg-5">

                    <h3 class="fw-bold mb-4">
                        Informasi Kontak
                    </h3>

                    <div class="mb-4">

                        <h6 class="fw-bold">
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            Alamat
                        </h6>

                        <p class="text-secondary">
                            Jl. Pendidikan No. 1
                        </p>

                    </div>

                    <div class="mb-4">

                        <h6 class="fw-bold">
                            <i class="bi bi-telephone text-primary me-2"></i>
                            Telepon
                        </h6>

                        <p class="text-secondary">
                            (022) 123456
                        </p>

                    </div>

                    <div>

                        <h6 class="fw-bold">
                            <i class="bi bi-envelope text-primary me-2"></i>
                            Email
                        </h6>

                        <p class="text-secondary">
                            info@sekolah.sch.id
                        </p>

                    </div>

                </div>


                <div class="col-lg-7">

                    <div class="card border-0 shadow-sm p-4">

                        <h4 class="fw-bold mb-4">
                            Kirim Pesan
                        </h4>

                        <form>

                            <div class="mb-3">

                                <label class="form-label">
                                    Nama
                                </label>

                                <input type="text" class="form-control" placeholder="Nama lengkap">

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input type="email" class="form-control" placeholder="Email">

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Pesan
                                </label>

                                <textarea class="form-control" rows="5" placeholder="Tulis pesan..."></textarea>

                            </div>


                            <button type="submit" class="btn btn-primary rounded-pill px-4">

                                Kirim Pesan

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
