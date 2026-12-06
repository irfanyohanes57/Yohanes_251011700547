@extends('layouts.admin')

@php $isEdit = $gallery->exists; @endphp

@section('title', $isEdit ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body">
        <form action="{{ $isEdit ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
              method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label" for="title">Judul <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}"
                       class="form-control @error('title') is-invalid @enderror">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="caption">Keterangan</label>
                <input type="text" id="caption" name="caption" value="{{ old('caption', $gallery->caption) }}"
                       class="form-control @error('caption') is-invalid @enderror">
                @error('caption') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="image">
                    Foto (jpg/png/webp, maks 2 MB) @unless ($isEdit)<span class="text-danger">*</span>@endunless
                </label>
                <input type="file" id="image" name="image" accept="image/*" data-preview="imgPreview"
                       class="form-control @error('image') is-invalid @enderror">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <img id="imgPreview" class="preview-img mt-2 {{ $gallery->image ? '' : 'd-none' }}"
                     src="{{ $gallery->image ? $gallery->image_url : '' }}" alt="Preview">
                @if ($isEdit)
                    <div class="form-text">Biarkan kosong jika tidak ingin mengganti foto.</div>
                @endif
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
