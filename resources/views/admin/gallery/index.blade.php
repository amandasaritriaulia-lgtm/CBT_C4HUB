@extends('layouts.app')

@section('title', 'Kelola Galeri')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Area administrator</p>
                    <h1>Kelola foto galeri</h1>
                    <p class="muted small">Foto yang dikelola di sini ditampilkan pada halaman galeri publik.</p>
                </div>
                <div class="form-actions admin-actions">
                    <a class="button button-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="button button-primary" href="{{ route('admin.gallery.create') }}">+ Tambah foto</a>
                </div>
            </div>

            @if ($fotoGaleris->isEmpty())
                <div class="empty-state">
                    <div class="icon-tile">G</div>
                    <strong>Belum ada foto galeri</strong>
                    <p class="small">Tambahkan foto kegiatan pertama untuk ditampilkan di halaman galeri.</p>
                    <a class="button button-primary button-small" href="{{ route('admin.gallery.create') }}">Tambah foto</a>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fotoGaleris as $fotoGaleri)
                                <tr>
                                    <td>
                                        <img class="table-thumbnail" src="{{ $fotoGaleri->gambar_url }}"
                                            alt="{{ $fotoGaleri->judul }}">
                                    </td>
                                    <td>
                                        <strong>{{ $fotoGaleri->judul }}</strong>
                                        @if ($fotoGaleri->deskripsi)
                                            <div class="muted small">{{ \Illuminate\Support\Str::limit($fotoGaleri->deskripsi, 70) }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $fotoGaleri->kategori ?: '—' }}</td>
                                    <td>
                                        <div class="table-actions">
                                            <a class="button button-outline"
                                                href="{{ route('admin.gallery.edit', $fotoGaleri) }}">Edit</a>
                                            <form class="inline-form" action="{{ route('admin.gallery.destroy', $fotoGaleri) }}"
                                                method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button button-danger" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($fotoGaleris->hasPages())
                    <div class="pagination">{{ $fotoGaleris->links() }}</div>
                @endif
            @endif
        </div>
    </div>
@endsection
