<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $site['site_name']) | {{ $site['site_name'] }}</title>
    <meta name="description" content="@yield('description', $site['tagline'])">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
</head>
<body>

<header class="nav-x">
    <div class="container-x inner">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo-mark"><i class="bi bi-trophy-fill"></i></span>
            {{ $site['site_name'] }}
        </a>
        <button class="nav-toggle" aria-label="Menu" onclick="document.getElementById('navLinks').classList.toggle('open')">
            <i class="bi bi-list"></i>
        </button>
        <nav class="nav-links" id="navLinks">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
            <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a>
            <a href="{{ route('articles') }}" class="{{ request()->routeIs('articles', 'article.show') ? 'active' : '' }}">Berita</a>
            <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Galeri</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
            <a href="{{ route('admin.login') }}"><i class="bi bi-lock"></i> Admin</a>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="container-x">
        <div class="footer-grid">
            <div>
                <h4>{{ $site['site_name'] }}</h4>
                <p>{{ $site['tagline'] }}</p>
                <p><i class="bi bi-geo-alt"></i> {{ $site['address'] }}</p>
            </div>
            <div>
                <h4>Menu</h4>
                <a href="{{ route('about') }}">Tentang Kami</a>
                <a href="{{ route('services') }}">Layanan &amp; Harga</a>
                <a href="{{ route('articles') }}">Berita</a>
                <a href="{{ route('gallery') }}">Galeri</a>
                <a href="{{ route('contact') }}">Kontak</a>
            </div>
            <div>
                <h4>Hubungi Kami</h4>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site['phone']) }}"><i class="bi bi-telephone"></i> {{ $site['phone'] }}</a>
                <a href="mailto:{{ $site['email'] }}"><i class="bi bi-envelope"></i> {{ $site['email'] }}</a>
                @if (! empty($site['instagram']))
                    <a href="https://instagram.com/{{ ltrim($site['instagram'], '@') }}" target="_blank" rel="noopener"><i class="bi bi-instagram"></i> {{ '@'.ltrim($site['instagram'], '@') }}</a>
                @endif
                <span><i class="bi bi-clock"></i> {{ $site['opening_hours'] }}</span>
            </div>
        </div>
        <div class="copy">
            <span>&copy; {{ date('Y') }} {{ $site['site_name'] }}. Hak cipta dilindungi.</span>
            <span>Dibuat dengan Laravel</span>
        </div>
    </div>
</footer>

@if (! empty($site['whatsapp']))
    <a class="wa-float" target="_blank" rel="noopener" aria-label="WhatsApp"
       href="https://wa.me/{{ $site['whatsapp'] }}?text={{ rawurlencode('Halo, saya ingin reservasi lapangan di '.$site['site_name']) }}">
        <i class="bi bi-whatsapp"></i>
    </a>
@endif

</body>
</html>
