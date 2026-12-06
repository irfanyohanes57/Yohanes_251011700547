@extends('layouts.admin')

@php $isEdit = $product->exists; @endphp

@section('title', $isEdit ? 'Ubah Produk/Layanan' : 'Tambah Produk/Layanan')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
              method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="category">Kategori <span class="text-danger">*</span></label>
                        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category', $product->category) === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="price">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price ?? 0) }}"
                                   class="form-control @error('price') is-invalid @enderror">
                            <div class="form-text">Isi 0 jika harga tidak ditampilkan ("Hubungi Kami").</div>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="price_unit">Satuan harga</label>
                            <input type="text" id="price_unit" name="price_unit" placeholder="contoh: jam"
                                   value="{{ old('price_unit', $product->price_unit) }}"
                                   class="form-control @error('price_unit') is-invalid @enderror">
                            @error('price_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-3">
                        <label class="form-label" for="image">Gambar (jpg/png/webp, maks 2 MB)</label>
                        <input type="file" id="image" name="image" accept="image/*" data-preview="imgPreview"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <img id="imgPreview" class="preview-img mt-2 {{ $product->image ? '' : 'd-none' }}"
                             src="{{ $product->image ? $product->image_url : '' }}" alt="Preview">
                        @if ($isEdit && $product->image)
                            <div class="form-text">Biarkan kosong jika tidak ingin mengganti gambar.</div>
                        @endif
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                               @checked($errors->any() ? old('is_active') : ($product->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Tampilkan di website</label>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
