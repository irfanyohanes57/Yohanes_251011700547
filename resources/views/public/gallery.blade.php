@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
<section class="page-head">
    <div class="container-x">
        <h1>Galeri</h1>
        <p>Dokumentasi lapangan, fasilitas, dan kegiatan.</p>
    </div>
</section>

<section class="section">
    <div class="container-x">
        @if ($galleries->isEmpty())
            <div class="empty">Belum ada foto di galeri.</div>
        @else
            <div class="gallery-grid">
                @foreach ($galleries as $g)
                    <figure class="gallery-item" style="margin:0">
                        <img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy">
                        <figcaption class="cap">
                            <strong>{{ $g->title }}</strong>
                            @if ($g->caption)<br>{{ $g->caption }}@endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            {{ $galleries->links() }}
        @endif
    </div>
</section>
@endsection
