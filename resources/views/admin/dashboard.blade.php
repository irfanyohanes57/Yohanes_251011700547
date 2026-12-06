@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="h4 fw-bold mb-1">Halo, {{ $admin->name }} 👋</h2>
    <p class="text-muted mb-0">Ringkasan data website {{ $site['site_name'] }}.</p>
</div>

{{-- Ringkasan jumlah data --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-newspaper"></i></div>
            <div>
                <div class="num">{{ $stats['articles'] }}</div>
                <div class="lbl">Artikel ({{ $stats['articles_published'] }} terbit)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-grid"></i></div>
            <div>
                <div class="num">{{ $stats['products'] }}</div>
                <div class="lbl">Produk/Layanan ({{ $stats['products_active'] }} aktif)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-images"></i></div>
            <div>
                <div class="num">{{ $stats['galleries'] }}</div>
                <div class="lbl">Foto Galeri</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon"><i class="bi bi-building"></i></div>
            <div>
                <div class="num">{{ $stats['profiles'] }}</div>
                <div class="lbl">Bagian Profil Perusahaan</div>
            </div>
        </div>
    </div>
</div>

{{-- Menu pengelolaan sistem --}}
<div class="card mb-4">
    <div class="card-header">Menu Pengelolaan</div>
    <div class="card-body">
        <div class="row g-2">
            <div class="col-6 col-md-4 col-xl-2"><a class="btn btn-outline-success w-100" href="{{ route('admin.profiles.index') }}"><i class="bi bi-building"></i><br>Profil</a></div>
            <div class="col-6 col-md-4 col-xl-2"><a class="btn btn-outline-success w-100" href="{{ route('admin.products.index') }}"><i class="bi bi-grid"></i><br>Produk/Layanan</a></div>
            <div class="col-6 col-md-4 col-xl-2"><a class="btn btn-outline-success w-100" href="{{ route('admin.articles.index') }}"><i class="bi bi-newspaper"></i><br>Artikel</a></div>
            <div class="col-6 col-md-4 col-xl-2"><a class="btn btn-outline-success w-100" href="{{ route('admin.galleries.index') }}"><i class="bi bi-images"></i><br>Galeri</a></div>
            <div class="col-6 col-md-4 col-xl-2"><a class="btn btn-outline-success w-100" href="{{ route('admin.reports.index') }}"><i class="bi bi-file-earmark-pdf"></i><br>Laporan PDF</a></div>
            <div class="col-6 col-md-4 col-xl-2"><a class="btn btn-outline-success w-100" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear"></i><br>Pengaturan</a></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                Artikel Terbaru <a href="{{ route('admin.articles.index') }}" class="small">Lihat semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($latestArticles as $a)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ \Illuminate\Support\Str::limit($a->title, 45) }}</span>
                        <span class="badge {{ $a->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $a->status === 'published' ? 'Terbit' : 'Draft' }}
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada artikel.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                Produk/Layanan Terbaru <a href="{{ route('admin.products.index') }}" class="small">Lihat semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($latestProducts as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ \Illuminate\Support\Str::limit($p->name, 40) }}</span>
                        <small class="text-muted">{{ $p->price_formatted }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada produk/layanan.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
