@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
<section class="page-head">
    <div class="container-x">
        <h1>Tentang Kami</h1>
        <p>Mengenal {{ $site['site_name'] }} lebih dekat.</p>
    </div>
</section>

<section class="section">
    <div class="container-x" style="max-width:900px">
        @forelse ($profiles as $profile)
            <div class="profile-block {{ $profile->image ? 'has-img' : '' }}">
                <div>
                    <span class="tag">{{ $profile->category }}</span>
                    <h3>{{ $profile->title }}</h3>
                    <div class="prose">{{ $profile->content }}</div>
                </div>
                @if ($profile->image)
                    <img src="{{ $profile->image_url }}" alt="{{ $profile->title }}" loading="lazy">
                @endif
            </div>
        @empty
            <div class="empty">Profil perusahaan belum diisi.</div>
        @endforelse
    </div>
</section>
@endsection
