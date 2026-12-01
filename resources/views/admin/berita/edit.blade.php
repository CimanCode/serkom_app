@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')

@section('content')

    <div class="card">

        <div class="card-body">

            <h5 class="fw-bold mb-4">
                Edit Berita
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


            <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Judul Berita
                    </label>

                    <input type="text" name="title" class="form-control" value="{{ old('title', $berita->title) }}"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Ringkasan
                    </label>

                    <textarea name="excerpt" rows="3" class="form-control">{{ old('excerpt', $berita->excerpt) }}</textarea>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Isi Berita
                    </label>

                    <textarea name="content" rows="10" class="form-control" required>{{ old('content', $berita->content) }}</textarea>

                </div>


                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Thumbnail
                            </label>

                            <input type="file" name="thumbnail" class="form-control"
                                accept="image/jpeg,image/png,image/webp">

                            <div class="form-text">
                                Kosongkan jika tidak ingin mengganti gambar.
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        @if ($berita->thumbnail)
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Thumbnail Saat Ini
                                </label>

                                <br>

                                <img src="{{ asset('storage/' . $berita->thumbnail) }}" class="rounded"
                                    style="width:180px;height:110px;object-fit:cover" alt="{{ $berita->title }}">

                            </div>
                        @endif

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Penulis
                    </label>

                    <input type="text" name="author" class="form-control" value="{{ old('author', $berita->author) }}">

                </div>


                <div class="form-check form-switch mb-4">

                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published"
                        {{ old('is_published', $berita->is_published) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_published">
                        Publikasikan berita
                    </label>

                </div>


                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Update Berita
                    </button>

                    <a href="{{ route('admin.berita.index') }}" class="btn btn-light">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection
