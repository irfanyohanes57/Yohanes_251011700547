@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Bagian Profil Perusahaan</span>
        <a href="{{ route('admin.profiles.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Bagian
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">Urutan</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Isi</th>
                    <th>Status</th>
                    <th class="text-end" style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profiles as $profile)
                    <tr>
                        <td>{{ $profile->sort_order }}</td>
                        <td class="fw-semibold">{{ $profile->title }}</td>
                        <td><span class="badge text-bg-light border">{{ $profile->category }}</span></td>
                        <td class="text-muted small">{{ \Illuminate\Support\Str::limit($profile->content, 80) }}</td>
                        <td>
                            <span class="badge {{ $profile->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $profile->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.profiles.edit', $profile) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Ubah
                            </a>
                            <form action="{{ route('admin.profiles.destroy', $profile) }}" method="POST" class="d-inline"
                                  data-confirm="Hapus bagian &quot;{{ $profile->title }}&quot;?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data profil.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($profiles->hasPages())
        <div class="card-footer bg-white">{{ $profiles->links() }}</div>
    @endif
</div>
<p class="text-muted small mt-3 mb-0">
    <i class="bi bi-info-circle"></i> Alamat, telepon, dan jam operasional diatur di menu
    <a href="{{ route('admin.settings.edit') }}">Pengaturan Website</a>.
</p>
@endsection
