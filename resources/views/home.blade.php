@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <div class="container hero-inner">
            <div>
                <p class="eyebrow">Portal resmi Rayon Cibedug 4</p>
                <h1>Selamat datang di C4 Hub</h1>
                <p>Pusat informasi, kegiatan, dan cerita kebersamaan Rayon Cibedug 4 · SMK Wikrama Bogor.</p>
                <div class="hero-actions">
                    <a class="button button-light" href="{{ route('announcements.index') }}">Jelajahi pengumuman <span aria-hidden="true">→</span></a>
                    <a class="button button-ghost" href="{{ route('profile') }}">Kenali rayon kami</a>
                </div>
            </div>
            <div class="hero-art">
                <img class="hero-photo" src="{{ asset('images/galeri/foto 6.jpeg') }}" alt="Siswa Rayon Cibedug 4">
            </div>
        </div>
    </section>

    <div class="container">
        <section class="stats-strip" aria-label="Ringkasan rayon">
            <div class="stat"><strong>33</strong><span>Siswa aktif</span></div>
            <div class="stat"><strong>5 hari</strong><span>Kegiatan rayon</span></div>
            <div class="stat"><strong>Cibedug</strong><span>Rayon 4</span></div>
            <div class="stat"><strong>Wikrama</strong><span>SMK Wikrama Bogor</span></div>
        </section>
    </div>

    <section class="section">
        <div class="container grid grid-2">
            <article class="card">
                <p class="eyebrow">Tentang kami</p>
                <h2>Belajar, bertumbuh, dan saling mendukung</h2>
                <p class="muted small">C4 Hub menjadi ruang bersama untuk mengikuti kabar rayon, melihat jadwal kegiatan, dan menyimpan momen kebersamaan siswa Cibedug 4.</p>
                <a class="button button-outline" href="{{ route('profile') }}">Lihat profil rayon</a>
            </article>
            <article class="card">
                <div class="card-title">
                    <div><p class="eyebrow">Informasi terbaru</p><h2>Pengumuman</h2></div>
                    <a class="small" href="{{ route('announcements.index') }}">Lihat semua →</a>
                </div>
                @forelse ($pengumumans as $pengumuman)
                    <a class="list-row" href="{{ route('announcements.show', $pengumuman) }}">
                        <span class="icon-tile">i</span>
                        <span class="list-row-content"><strong>{{ $pengumuman->judul }}</strong><span>{{ \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('d M Y') }}</span></span>
                        <span class="muted" aria-hidden="true">→</span>
                    </a>
                @empty
                    <div class="empty-state"><div class="icon-tile">i</div><strong>Belum ada pengumuman</strong><p class="small">Informasi terbaru akan muncul di sini.</p></div>
                @endforelse
            </article>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="section-heading"><p class="eyebrow">Jelajahi C4 Hub</p><h2>Semua yang kamu perlukan, di satu tempat</h2></div>
            <div class="grid grid-3">
                <a class="card" href="{{ route('schedule') }}"><div class="icon-tile">J</div><h3 style="margin:14px 0 6px">Jadwal kegiatan</h3><p class="muted small">Lihat agenda dan kegiatan terdekat rayon.</p></a>
                <a class="card" href="{{ route('gallery') }}"><div class="icon-tile">G</div><h3 style="margin:14px 0 6px">Galeri rayon</h3><p class="muted small">Kenang kembali momen seru bersama C4.</p></a>
                <a class="card" href="{{ route('register') }}"><div class="icon-tile">↗</div><h3 style="margin:14px 0 6px">Gabung ke C4 Hub</h3><p class="muted small">Buat akun untuk melihat dashboard siswa.</p></a>
            </div>
        </div>
    </section>
@endsection
