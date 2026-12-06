@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted">Total {{ $galleries->total() }} foto</span>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Foto
    </a>
</div>

<div class="row g-3">
    @forelse ($galleries as $gallery)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card h-100">
                <img src="{{ $gallery->image_url }}" class="card-img-top" alt="{{ $gallery->title }}"
                     style="height:170px;object-fit:cover;border-radius:12px 12px 0 0">
                <div class="card-body">
                    <div class="fw-semibold">{{ $gallery->title }}</div>
                    <small class="text-muted">{{ $gallery->caption }}</small>
                </div>
                <div class="card-footer bg-white border-0 pt-0 d-flex gap-2">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-pencil-square"></i> Ubah
                    </a>
                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST"
                          data-confirm="Hapus foto &quot;{{ $gallery->title }}&quot;?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-muted py-5">
                <i class="bi bi-images fs-1 d-block mb-2"></i>
                Belum ada foto. Klik <strong>Tambah Foto</strong> untuk mengunggah.
            </div></div>
        </div>
    @endforelse
</div>

@if ($galleries->hasPages())
    <div class="mt-3">{{ $galleries->links() }}</div>
@endif
@endsection
