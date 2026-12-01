@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page-title', 'Kelola Galeri')

@section('content')

    <div class="card">

        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">
                        Galeri Sekolah
                    </h5>

                    <p class="text-muted mb-0">
                        Kelola dokumentasi foto kegiatan sekolah.
                    </p>
                </div>

                <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Foto
                </a>

            </div>


            <form method="GET" action="{{ route('admin.galeri.index') }}" class="mb-4">

                <div class="input-group">

                    <input type="text" name="search" class="form-control" placeholder="Cari judul foto..."
                        value="{{ request('search') }}">

                    <button class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>

                    @if (request('search'))
                        <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif

                </div>

            </form>


            <div class="row g-4">

                @forelse($galleries as $gallery)
                    <div class="col-sm-6 col-lg-4 col-xl-3">

                        <div class="card h-100 border">

                            <img src="{{ asset('storage/' . $gallery->image) }}" class="card-img-top"
                                style="height:180px;object-fit:cover" alt="{{ $gallery->title }}">

                            <div class="card-body">

                                <h6 class="fw-bold">
                                    {{ $gallery->title }}
                                </h6>

                                <p class="text-muted small">
                                    {{ Str::limit($gallery->description, 80) }}
                                </p>

                                <div class="mb-3">

                                    @if ($gallery->is_active)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>
                                    @endif

                                </div>


                                <div class="d-flex gap-1">

                                    <a href="{{ route('admin.galeri.edit', $gallery) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>


                                    <form method="POST" action="{{ route('admin.galeri.toggle-active', $gallery) }}">

                                        @csrf

                                        <button
                                            class="btn btn-sm {{ $gallery->is_active ? 'btn-secondary' : 'btn-success' }}">
                                            <i class="bi {{ $gallery->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                        </button>

                                    </form>


                                    <form method="POST" action="{{ route('admin.galeri.destroy', $gallery) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="text-center py-5">

                            <i class="bi bi-images fs-1 text-muted"></i>

                            <p class="text-muted mt-2">
                                Belum ada foto galeri.
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>


            <div class="mt-4">

                {{ $galleries->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

@endsection
