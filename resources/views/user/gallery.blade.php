@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">{{ $portalSettings->get('gallery_eyebrow') }}</p><h1>{{ $portalSettings->get('gallery_title') }}</h1><p class="muted small">{{ $portalSettings->get('gallery_description') }}</p></div></div>
            @if ($fotoGaleris->isNotEmpty())
                <div class="gallery-grid">
                    @foreach ($fotoGaleris as $fotoGaleri)
                        <article class="gallery-item">
                            <img src="{{ $fotoGaleri->gambar_url }}" alt="{{ $fotoGaleri->judul }}" loading="lazy">
                            <div class="gallery-copy">
                                @if ($fotoGaleri->kategori)
                                    <span class="badge">{{ $fotoGaleri->kategori }}</span>
                                @endif
                                <h3>{{ $fotoGaleri->judul }}</h3>
                                @if ($fotoGaleri->deskripsi)
                                    <p>{{ $fotoGaleri->deskripsi }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="icon-tile">G</div>
                    <strong>Belum ada foto galeri</strong>
                    <p class="small">Foto kegiatan Rayon Cibedug 4 akan ditampilkan di sini.</p>
                </div>
            @endif
            @if ($fotoGaleris->hasPages())
                <div class="pagination">{{ $fotoGaleris->links() }}</div>
            @endif
        </div>
    </div>
@endsection
