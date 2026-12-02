@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">Dokumentasi dan memori</p><h1>Galeri Cibedug 4</h1><p class="muted small">Momen kebersamaan, kegiatan, dan cerita siswa C4.</p></div></div>
            <div class="gallery-grid">
                @php
                    $galleryItems = [
                        ['Tahun baru bersama Cibedug 4', 'Kebersamaan', asset('images/galeri/foto 1.jpeg')],
                        ['Aksi bersih lingkungan', 'Kedisiplinan', asset('images/galeri/foto 8.jpeg')],
                        ['Angkatan 30 cibedug 4 jadi petugas 17 Agustus', 'Kegiatan', asset('images/galeri/foto 3.jpeg')],
                        ['Foto pertama angkatan 30 rayon cibedug 4', 'Kegiatan', asset('images/galeri/foto 4.jpeg')],
                        ['Parade Budaya', 'Acara', asset('images/galeri/foto 6.jpeg')],
                        ['Alhamdulillah Cibedug 4 juara 3 dalam rangka parade budaya', 'Kejuaraan', asset('images/galeri/foto 7.jpeg')],
                    ];
                @endphp
                @foreach ($galleryItems as [$title, $category, $image])
                    <article class="gallery-item">
                        <img src="{{ $image }}" alt="{{ $title }}" loading="lazy">
                        <div class="gallery-copy"><span class="badge">{{ $category }}</span><h3 style="margin-top:10px">{{ $title }}</h3><p>Momen kebersamaan siswa Rayon Cibedug 4.</p></div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
@endsection
