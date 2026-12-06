@extends('layouts.admin')

@php $isEdit = $article->exists; @endphp

@section('title', $isEdit ? 'Ubah Artikel' : 'Tambah Artikel')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ $isEdit ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
              method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}"
                               class="form-control @error('title') is-invalid @enderror">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="excerpt">Ringkasan</label>
                        <textarea id="excerpt" name="excerpt" rows="2"
                                  class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
                        @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="content">Isi Artikel <span class="text-danger">*</span></label>
                        <textarea id="content" name="content" rows="12"
                                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-3">
                        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $article->status) === 'published')>Terbit</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="image">Gambar (jpg/png/webp, maks 2 MB)</label>
                        <input type="file" id="image" name="image" accept="image/*" data-preview="imgPreview"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <img id="imgPreview" class="preview-img mt-2 {{ $article->image ? '' : 'd-none' }}"
                             src="{{ $article->image ? $article->image_url : '' }}" alt="Preview">
                        @if ($isEdit && $article->image)
                            <div class="form-text">Biarkan kosong jika tidak ingin mengganti gambar.</div>
                        @endif
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
