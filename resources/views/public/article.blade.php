@extends('layouts.public')

@section('title', $article->title)
@section('description', $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 150))

@section('content')
<section class="page-head">
    <div class="container-x article-wrap">
        <h1 style="font-size:clamp(1.9rem,4vw,2.8rem)">{{ $article->title }}</h1>
        <p>
            <i class="bi bi-calendar3"></i> {{ $article->published_at?->translatedFormat('d F Y') }}
            @if ($article->author) &nbsp;&bull;&nbsp; <i class="bi bi-person"></i> {{ $article->author->name }} @endif
        </p>
    </div>
</section>

<section class="section">
    <div class="container-x article-wrap">
        @if ($article->image)
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="article-cover">
        @endif

        <div class="prose" style="font-size:1.05rem">{{ $article->content }}</div>

        <p style="margin-top:2rem"><a href="{{ route('articles') }}">&larr; Kembali ke daftar berita</a></p>
    </div>
</section>

@if ($others->isNotEmpty())
<section class="section alt">
    <div class="container-x">
        <div class="section-head"><h2 style="font-size:2rem">Artikel lainnya</h2></div>
        <div class="grid-3">
            @foreach ($others as $a)
                <article class="card-x">
                    @if ($a->image)
                        <img class="media" src="{{ $a->image_url }}" alt="{{ $a->title }}" loading="lazy">
                    @else
                        <div class="ph"><i class="bi bi-newspaper"></i></div>
                    @endif
                    <div class="body">
                        <h3>{{ $a->title }}</h3>
                        <a class="more" href="{{ route('article.show', $a->slug) }}">Baca &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
