@extends('layouts.public')

@section('title', 'Layanan & Harga')

@section('content')
<section class="page-head">
    <div class="container-x">
        <h1>Layanan &amp; Harga</h1>
        <p>Pilih lapangan dan fasilitas sesuai kebutuhan Anda.</p>
    </div>
</section>

<section class="section">
    <div class="container-x">
        @forelse ($grouped as $category => $items)
            <div class="section-head" style="margin-top:{{ $loop->first ? '0' : '2.5rem' }}">
                <span class="kicker">Kategori</span>
                <h2 style="font-size:2.2rem">{{ $category }}</h2>
            </div>
            <div class="grid-3">
                @foreach ($items as $p)
                    <article class="card-x">
                        @if ($p->image)
                            <img class="media" src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy">
                        @else
                            <div class="ph"><i class="bi bi-trophy"></i></div>
                        @endif
                        <div class="body">
                            <h3>{{ $p->name }}</h3>
                            <p>{{ $p->description }}</p>
                            <div class="price">{{ $p->price_formatted }}</div>
                        </div>
                    </article>
                @endforeach
            </div>
        @empty
            <div class="empty">Belum ada layanan yang ditampilkan.</div>
        @endforelse
    </div>
</section>
@endsection
