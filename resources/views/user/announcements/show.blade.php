@extends('layouts.app')

@section('title', $pengumuman->judul)

@section('content')
    <div class="page-wrap">
        <article class="container card" style="max-width:820px">
            <a class="small" href="{{ route('announcements.index') }}">← Kembali ke pengumuman</a>
            <div class="divider"></div>
            <div class="detail-meta"><span class="badge">Informasi rayon</span><span class="muted small">{{ \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('d F Y') }}</span></div>
            <h1>{{ $pengumuman->judul }}</h1>
            @if ($pengumuman->gambar)
                <img class="announcement-image" src="{{ asset('storage/' . $pengumuman->gambar) }}"
                    alt="Gambar untuk {{ $pengumuman->judul }}">
            @elseif (Auth::check() && Auth::user()->role === 'admin')
                <div class="announcement-image-prompt">
                    <span class="muted small">Gambar belum ditambahkan untuk pengumuman ini.</span>
                    <a class="button button-outline button-small"
                        href="{{ route('admin.announcements.edit', $pengumuman) }}">Tambah gambar</a>
                </div>
            @endif
            <div class="article-content">{{ $pengumuman->konten }}</div>
        </article>
    </div>
@endsection
