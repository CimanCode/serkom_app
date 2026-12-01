@extends('layouts.admin')

@section('title', 'Edit Galeri')
@section('page-title', 'Edit Galeri')

@section('content')

    <div class="card">

        <div class="card-body">

            <h5 class="fw-bold mb-4">
                Edit Foto Galeri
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


            <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Judul Foto
                    </label>

                    <input type="text" name="title" class="form-control" value="{{ old('title', $galeri->title) }}"
                        required>

                </div>


                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Ganti Foto
                            </label>

                            <input type="file" name="image" class="form-control"
                                accept="image/jpeg,image/png,image/webp">

                            <div class="form-text">
                                Kosongkan jika tidak ingin mengganti foto.
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Foto Saat Ini
                        </label>

                        <div>

                            <img src="{{ asset('storage/' . $galeri->image) }}" class="rounded"
                                style="width:200px;height:130px;object-fit:cover" alt="{{ $galeri->title }}">

                        </div>

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="description" rows="4" class="form-control">{{ old('description', $galeri->description) }}</textarea>

                </div>


                <div class="form-check form-switch mb-4">

                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                        {{ old('is_active', $galeri->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Tampilkan di website
                    </label>

                </div>


                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Update Foto
                    </button>

                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-light">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection
