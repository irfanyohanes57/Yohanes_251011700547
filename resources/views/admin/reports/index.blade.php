@extends('layouts.admin')

@section('title', 'Laporan PDF')

@section('content')
<div class="row g-3">
    {{-- Laporan Produk/Layanan --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-grid"></i> Laporan Produk / Layanan</div>
            <div class="card-body">
                <p class="text-muted">Total data: <strong>{{ $productCount }}</strong>. Pilih filter lalu cetak ke PDF.</p>
                <form action="{{ route('admin.reports.products.pdf') }}" method="GET" target="_blank">
                    <div class="mb-3">
                        <label class="form-label" for="category">Kategori</label>
                        <select name="category" id="category" class="form-select">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="pstatus">Status</label>
                        <select name="status" id="pstatus" class="form-select">
                            <option value="">Semua status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-printer"></i> Cetak PDF
                        </button>
                        <button type="submit" name="download" value="1" class="btn btn-outline-success">
                            <i class="bi bi-download"></i> Unduh PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Laporan Artikel --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-newspaper"></i> Laporan Artikel</div>
            <div class="card-body">
                <p class="text-muted">Total data: <strong>{{ $articleCount }}</strong>. Pilih filter lalu cetak ke PDF.</p>
                <form action="{{ route('admin.reports.articles.pdf') }}" method="GET" target="_blank">
                    <div class="mb-3">
                        <label class="form-label" for="astatus">Status</label>
                        <select name="status" id="astatus" class="form-select">
                            <option value="">Semua status</option>
                            <option value="published">Terbit</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-printer"></i> Cetak PDF
                        </button>
                        <button type="submit" name="download" value="1" class="btn btn-outline-success">
                            <i class="bi bi-download"></i> Unduh PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
