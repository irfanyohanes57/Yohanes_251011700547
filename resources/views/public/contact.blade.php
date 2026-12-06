@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
<section class="page-head">
    <div class="container-x">
        <h1>Kontak</h1>
        <p>Reservasi lapangan atau tanya-tanya? Hubungi kami.</p>
    </div>
</section>

<section class="section">
    <div class="container-x contact-grid">
        <div>
            <div class="contact-card"><i class="bi bi-geo-alt-fill"></i><div><small>Alamat</small>{{ $site['address'] }}</div></div>
            <div class="contact-card"><i class="bi bi-telephone-fill"></i><div><small>Telepon</small>{{ $site['phone'] }}</div></div>
            <div class="contact-card"><i class="bi bi-envelope-fill"></i><div><small>Email</small>{{ $site['email'] }}</div></div>
            <div class="contact-card"><i class="bi bi-clock-fill"></i><div><small>Jam Operasional</small>{{ $site['opening_hours'] }}</div></div>
        </div>
        <div>
            <div class="about-box">
                <h3>Reservasi Cepat</h3>
                <p>Kirim pesan via WhatsApp: sebutkan jenis lapangan, tanggal, dan jam yang diinginkan.</p>
                @if (! empty($site['whatsapp']))
                    <a class="btn-x btn-lime" target="_blank" rel="noopener"
                       href="https://wa.me/{{ $site['whatsapp'] }}?text={{ rawurlencode('Halo, saya ingin reservasi lapangan di '.$site['site_name']) }}">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp
                    </a>
                @endif
                @if (! empty($site['maps_url']))
                    <a class="btn-x btn-ghost" target="_blank" rel="noopener" href="{{ $site['maps_url'] }}" style="margin-top:.7rem">
                        <i class="bi bi-map"></i> Buka Google Maps
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
