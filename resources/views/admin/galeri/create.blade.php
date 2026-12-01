@extends('layouts.admin')

@section('title', 'Tambah Galeri')
@section('page-title', 'Tambah Galeri')

@section('content')

    <div class="card">

        <div class="card-body">

            <h5 class="fw-bold mb-4">
                Tambah Foto Galeri
            </h5>


            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">

                @csrf


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Judul Foto
                    </label>

                    <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                        placeholder="Contoh: Upacara Hari Senin" required>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Foto
                    </label>

                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp"
                        required>

                    <div class="form-text">
                        JPG, JPEG, PNG atau WEBP. Maksimal 4 MB.
                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="description" rows="4" class="form-control" placeholder="Deskripsi foto...">{{ old('description') }}</textarea>

                </div>


                <div class="form-check form-switch mb-4">

                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>

                    <label class="form-check-label" for="is_active">
                        Tampilkan di website
                    </label>

                </div>


                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Foto
                    </button>

                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-light">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection
