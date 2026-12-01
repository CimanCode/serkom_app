@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')

    <section class="py-5 bg-white">

        <div class="container">

            <div class="text-center py-4">

                <span class="text-primary fw-semibold">
                    TENTANG KAMI
                </span>

                <h1 class="fw-bold mt-2">
                    Profil Sekolah
                </h1>

                <p class="text-secondary">
                    Mengenal lebih dekat SMK Nusantara
                </p>

            </div>

        </div>

    </section>


    <section class="section">

        <div class="container">

            <div class="row g-5">

                <div class="col-lg-5">

                    <img src="{{ asset('assets/img/hero-image.webp') }}" class="img-fluid rounded-4" alt="Gedung Sekolah">

                </div>

                <div class="col-lg-7">

                    <h2 class="fw-bold mb-4">
                        Tentang SMK Nusantara
                    </h2>

                    <p class="text-secondary">

                        SMK Nusantara merupakan sekolah
                        menengah kejuruan yang berkomitmen
                        dalam memberikan pendidikan
                        berkualitas berbasis kompetensi.

                    </p>

                    <p class="text-secondary">

                        Sekolah mengembangkan potensi
                        peserta didik melalui pembelajaran
                        akademik, praktik kejuruan,
                        pengembangan karakter dan
                        kegiatan ekstrakurikuler.

                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- TABEL PROFIL --}}

    <section class="section bg-white">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="fw-bold">
                    Informasi Profil Sekolah
                </h2>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <tbody>

                        <tr>
                            <th width="30%">
                                Nama Sekolah
                            </th>

                            <td>
                                SMK Nusantara
                            </td>
                        </tr>

                        <tr>
                            <th>
                                NPSN
                            </th>

                            <td>
                                12345678
                            </td>
                        </tr>

                        <tr>
                            <th>
                                NSS
                            </th>

                            <td>
                                123456789012
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Status Sekolah
                            </th>

                            <td>
                                Swasta
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Akreditasi
                            </th>

                            <td>
                                A
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Kepala Sekolah
                            </th>

                            <td>
                                Dr. Ahmad Hidayat, M.Pd.
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Tahun Berdiri
                            </th>

                            <td>
                                2005
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Alamat
                            </th>

                            <td>
                                Jl. Pendidikan No. 1
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Telepon
                            </th>

                            <td>
                                (022) 123456
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Email
                            </th>

                            <td>
                                info@sekolah.sch.id
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    {{-- VISI MISI --}}

    <section class="section">

        <div class="container">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="card border-0 shadow-sm h-100 p-4">

                        <div class="card-body">

                            <div class="stat-icon mb-4">

                                <i class="bi bi-eye-fill"></i>

                            </div>

                            <h3 class="fw-bold">
                                Visi
                            </h3>

                            <p class="text-secondary">

                                Menjadi sekolah kejuruan unggul
                                yang menghasilkan lulusan
                                berkarakter, kompeten,
                                mandiri dan berdaya saing.

                            </p>

                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="card border-0 shadow-sm h-100 p-4">

                        <div class="card-body">

                            <div class="stat-icon mb-4">

                                <i class="bi bi-bullseye"></i>

                            </div>

                            <h3 class="fw-bold">
                                Misi
                            </h3>

                            <ul class="text-secondary">

                                <li>
                                    Menyelenggarakan pendidikan
                                    berkualitas.
                                </li>

                                <li>
                                    Mengembangkan kompetensi
                                    peserta didik.
                                </li>

                                <li>
                                    Membentuk karakter positif.
                                </li>

                                <li>
                                    Meningkatkan kerja sama
                                    dengan dunia industri.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
