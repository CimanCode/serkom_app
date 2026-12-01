@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('page-title', 'Tambah Berita')

@section('content')

    <div class="card">

        <div class="card-body">

            <h5 class="fw-bold mb-4">
                Tambah Berita
            </h5>


            @if ($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        Terdapat kesalahan:
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">

                @csrf


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Judul Berita
                    </label>

                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title') }}" placeholder="Contoh: Siswa SMK Nusantara Raih Juara..." required>

                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Ringkasan
                    </label>

                    <textarea name="excerpt" rows="3" class="form-control @error('excerpt') is-invalid @enderror"
                        placeholder="Ringkasan singkat berita...">{{ old('excerpt') }}</textarea>

                    @error('excerpt')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Isi Berita
                    </label>

                    <textarea name="content" rows="10" class="form-control @error('content') is-invalid @enderror"
                        placeholder="Tulis isi berita..." required>{{ old('content') }}</textarea>

                    @error('content')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Thumbnail
                            </label>

                            <input type="file" name="thumbnail"
                                class="form-control @error('thumbnail') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp" required>

                            <div class="form-text">
                                JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                            </div>

                            @error('thumbnail')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Penulis
                            </label>

                            <input type="text" name="author" class="form-control" value="{{ old('author') }}"
                                placeholder="Administrator">

                        </div>

                    </div>

                </div>


                <div class="form-check form-switch mb-4">

                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published"
                        {{ old('is_published') ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_published">
                        Publikasikan berita sekarang
                    </label>

                </div>


                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Berita
                    </button>

                    <a href="{{ route('admin.berita.index') }}" class="btn btn-light">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection
