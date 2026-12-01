@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page-title', 'Kelola Berita')

@section('content')

    <div class="card">

        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">
                        Daftar Berita
                    </h5>

                    <p class="text-muted mb-0">
                        Kelola berita dan informasi sekolah.
                    </p>
                </div>

                <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Berita
                </a>

            </div>


            <form method="GET" action="{{ route('admin.berita.index') }}" class="mb-4">

                <div class="input-group">

                    <input type="text" name="search" class="form-control" placeholder="Cari judul atau penulis..."
                        value="{{ request('search') }}">

                    <button class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>

                    @if (request('search'))
                        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif

                </div>

            </form>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th width="70">#</th>
                            <th width="100">Gambar</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="180">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($news as $item)
                            <tr>

                                <td>
                                    {{ $news->firstItem() + $loop->index }}
                                </td>

                                <td>

                                    @if ($item->thumbnail)
                                        <img src="{{ asset('storage/' . $item->thumbnail) }}" width="80" height="55"
                                            class="rounded" alt="{{ $item->title }}">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="width:80px;height:55px">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif

                                </td>

                                <td>
                                    <strong>
                                        {{ $item->title }}
                                    </strong>

                                    <div class="small text-muted">
                                        /berita/{{ $item->slug }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->author ?: '-' }}
                                </td>

                                <td>

                                    @if ($item->is_published)
                                        <span class="badge bg-success">
                                            Published
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Draft
                                        </span>
                                    @endif

                                </td>

                                <td>
                                    {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-sm btn-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>


                                        <form method="POST" action="{{ route('admin.berita.toggle-publish', $item) }}">
                                            @csrf

                                            <button
                                                class="btn btn-sm {{ $item->is_published ? 'btn-secondary' : 'btn-success' }}"
                                                title="{{ $item->is_published ? 'Unpublish' : 'Publish' }}">
                                                <i class="bi {{ $item->is_published ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                            </button>

                                        </form>


                                        <form method="POST" action="{{ route('admin.berita.destroy', $item) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus berita ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-newspaper fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada berita.
                                    </p>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="mt-4">

                {{ $news->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

@endsection
