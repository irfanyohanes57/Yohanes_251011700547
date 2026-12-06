@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
{{-- HERO --}}
<section class="hero">
    <div class="container-x hero-grid">
        <div>
            <span class="eyebrow">Sport Center</span>
            <h1>Main lebih seru di <span>{{ $site['site_name'] }}</span></h1>
            <p>{{ $site['tagline'] }}. Futsal, badminton, basket, dan mini soccer dalam satu tempat.</p>
            <div style="display:flex;gap:.8rem;flex-wrap:wrap;margin-top:1.6rem">
                <a href="{{ route('services') }}" class="btn-x btn-lime"><i class="bi bi-grid"></i> Lihat Layanan</a>
                @if (! empty($site['whatsapp']))
                    <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener" class="btn-x btn-ghost">
                        <i class="bi bi-whatsapp"></i> Reservasi via WhatsApp
                    </a>
                @endif
            </div>
        </div>
        <div class="hero-photo">
            <img src="{{ asset('img/hero.jpg') }}" alt="{{ $site['site_name'] }}">
        </div>
    </div>
</section>

{{-- INFO STRIP --}}
<section class="strip">
    <div class="container-x">
        <div class="grid">
            <div class="item"><i class="bi bi-clock"></i><div><small>Jam Operasional</small>{{ $site['opening_hours'] }}</div></div>
            <div class="item"><i class="bi bi-geo-alt"></i><div><small>Lokasi</small>{{ \Illuminate\Support\Str::limit($site['address'], 48) }}</div></div>
            <div class="item"><i class="bi bi-telephone"></i><div><small>Telepon</small>{{ $site['phone'] }}</div></div>
        </div>
    </div>
</section>

{{-- TENTANG --}}
<section class="section">
    <div class="container-x about-grid">
        <div>
            <span class="kicker">Tentang Kami</span>
            <h2 style="font-size:2.8rem;text-transform:uppercase;margin:.3rem 0 1rem;color:var(--green-dark)">
                {{ $profile->title ?? 'Pusat olahraga untuk semua' }}
            </h2>
            <p class="prose">{{ \Illuminate\Support\Str::limit($profile->content ?? $site['tagline'], 420) }}</p>
            <a href="{{ route('about') }}" class="btn-x btn-green" style="margin-top:.8rem">Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="about-box">
            <h3>Kenapa Pandu Jaya Permai?</h3>
            <ul class="checklist">
                <li><i class="bi bi-check-circle-fill"></i> Lapangan bersih dan terawat</li>
                <li><i class="bi bi-check-circle-fill"></i> Pencahayaan terang, nyaman malam hari</li>
                <li><i class="bi bi-check-circle-fill"></i> Harga bersahabat, paket bulanan tersedia</li>
                <li><i class="bi bi-check-circle-fill"></i> Reservasi mudah lewat WhatsApp</li>
                <li><i class="bi bi-check-circle-fill"></i> Parkir luas, kantin, dan ruang ganti</li>
            </ul>
        </div>
    </div>
</section>

{{-- LAYANAN --}}
<section class="section alt">
    <div class="container-x">
        <div class="section-head">
            <span class="kicker">Layanan Kami</span>
            <h2>Pilih lapangan favoritmu</h2>
        </div>
        @if ($products->isEmpty())
            <div class="empty">Belum ada layanan yang ditampilkan.</div>
        @else
            <div class="grid-3">
                @foreach ($products as $p)
                    <article class="card-x">
                        @if ($p->image)
                            <img class="media" src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy">
                        @else
                            <div class="ph"><i class="bi bi-trophy"></i></div>
                        @endif
                        <div class="body">
                            <span class="tag">{{ $p->category }}</span>
                            <h3>{{ $p->name }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($p->description, 100) }}</p>
                            <div class="price">{{ $p->price_formatted }}</div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div style="text-align:center;margin-top:2rem">
                <a href="{{ route('services') }}" class="btn-x btn-green">Semua Layanan <i class="bi bi-arrow-right"></i></a>
            </div>
        @endif
    </div>
</section>

{{-- BERITA --}}
<section class="section">
    <div class="container-x">
        <div class="section-head">
            <span class="kicker">Berita &amp; Artikel</span>
            <h2>Kabar terbaru</h2>
        </div>
        @if ($articles->isEmpty())
            <div class="empty">Belum ada artikel yang diterbitkan.</div>
        @else
            <div class="grid-3">
                @foreach ($articles as $a)
                    <article class="card-x">
                        @if ($a->image)
                            <img class="media" src="{{ $a->image_url }}" alt="{{ $a->title }}" loading="lazy">
                        @else
                            <div class="ph"><i class="bi bi-newspaper"></i></div>
                        @endif
                        <div class="body">
                            <small class="article-meta">{{ $a->published_at?->translatedFormat('d F Y') }}</small>
                            <h3>{{ $a->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($a->excerpt ?: strip_tags($a->content), 110) }}</p>
                            <a class="more" href="{{ route('article.show', $a->slug) }}">Baca selengkapnya &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- GALERI --}}
@if ($galleries->isNotEmpty())
<section class="section alt">
    <div class="container-x">
        <div class="section-head">
            <span class="kicker">Galeri</span>
            <h2>Suasana di lapangan</h2>
        </div>
        <div class="gallery-grid">
            @foreach ($galleries as $g)
                <figure class="gallery-item" style="margin:0">
                    <img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy">
                    <figcaption class="cap">{{ $g->title }}</figcaption>
                </figure>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:2rem">
            <a href="{{ route('gallery') }}" class="btn-x btn-green">Lihat Semua Foto</a>
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="section" style="padding-bottom:0">
    <div class="container-x">
        <div class="cta">
            <h2>Siap main? <span>Booking sekarang!</span></h2>
            <a href="{{ route('contact') }}" class="btn-x btn-lime"><i class="bi bi-calendar-check"></i> Hubungi Kami</a>
        </div>
    </div>
</section>
@endsection
