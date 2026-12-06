@extends('layouts.admin')

@section('title', 'Artikel / Berita')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul...">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Artikel
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:50px">#</th>
                    <th style="width:80px">Gambar</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end" style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td>{{ $articles->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($article->image)
                                <img src="{{ $article->image_url }}" class="thumb" alt="">
                            @else
                                <div class="thumb-placeholder"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $article->title }}</div>
                            <small class="text-muted">/berita/{{ $article->slug }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $article->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                            </span>
                        </td>
                        <td><small>{{ $article->created_at?->translatedFormat('d M Y') }}</small></td>
                        <td class="text-end">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Ubah
                            </a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                                  data-confirm="Hapus artikel &quot;{{ $article->title }}&quot;?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($articles->hasPages())
        <div class="card-footer bg-white">{{ $articles->links() }}</div>
    @endif
</div>
@endsection
