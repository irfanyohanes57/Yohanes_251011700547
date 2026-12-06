@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@php
    $fields = [
        'site_name'     => ['Nama Website / Perusahaan', 'text', true],
        'tagline'       => ['Tagline', 'text', false],
        'address'       => ['Alamat', 'text', true],
        'phone'         => ['Telepon', 'text', true],
        'whatsapp'      => ['No. WhatsApp (format 62812..., tanpa + atau spasi)', 'text', false],
        'email'         => ['Email', 'email', true],
        'opening_hours' => ['Jam Operasional', 'text', false],
        'instagram'     => ['Username Instagram (tanpa @)', 'text', false],
        'maps_url'      => ['Link Google Maps (https://...)', 'text', false],
    ];
@endphp

@section('content')
<div class="card" style="max-width:760px">
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            @foreach ($fields as $name => [$label, $type, $required])
                <div class="mb-3">
                    <label class="form-label" for="{{ $name }}">
                        {{ $label }} @if ($required)<span class="text-danger">*</span>@endif
                    </label>
                    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
                           value="{{ old($name, $settings[$name] ?? '') }}"
                           class="form-control @error($name) is-invalid @enderror">
                    @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endforeach

            <button type="submit" class="btn btn-brand"><i class="bi bi-save"></i> Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
