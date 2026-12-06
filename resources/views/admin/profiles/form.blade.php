@extends('layouts.admin')

@php $isEdit = $profile->exists; @endphp

@section('title', $isEdit ? 'Ubah Profil Perusahaan' : 'Tambah Profil Perusahaan')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ $isEdit ? route('admin.profiles.update', $profile) : route('admin.profiles.store') }}"
              method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label" for="title">Judul <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" value="{{ old('title', $profile->title) }}"
                                   class="form-control @error('title') is-invalid @enderror">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="category">Kategori <span class="text-danger">*</span></label>
                            <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="">-- Pilih --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}" @selected(old('category', $profile->category) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="content">Isi <span class="text-danger">*</span></label>
                        <textarea id="content" name="content" rows="8"
                                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $profile->content) }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-3">
                        <label class="form-label" for="sort_order">Urutan tampil <span class="text-danger">*</span></label>
                        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $profile->sort_order ?? 0) }}"
                               class="form-control @error('sort_order') is-invalid @enderror">
                        @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="image">Gambar (opsional, maks 2 MB)</label>
                        <input type="file" id="image" name="image" accept="image/*" data-preview="imgPreview"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <img id="imgPreview" class="preview-img mt-2 {{ $profile->image ? '' : 'd-none' }}"
                             src="{{ $profile->image ? $profile->image_url : '' }}" alt="Preview">
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                               @checked($errors->any() ? old('is_active') : ($profile->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Tampilkan di website</label>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.profiles.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
