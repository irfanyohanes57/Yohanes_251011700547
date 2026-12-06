@extends('layouts.public')

@section('title', 'Berita')

@section('content')
<section class="page-head">
    <div class="container-x">
        <h1>Berita &amp; Artikel</h1>
        <p>Informasi, tips, dan kabar terbaru dari {{ $site['site_name'] }}.</p>
    </div>
</section>

<section class="section">
    <div class="container-x">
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
                            <p>{{ \Illuminate\Support\Str::limit($a->excerpt ?: strip_tags($a->content), 120) }}</p>
                            <a class="more" href="{{ route('article.show', $a->slug) }}">Baca selengkapnya &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $articles->links() }}
        @endif
    </div>
</section>
@endsection
