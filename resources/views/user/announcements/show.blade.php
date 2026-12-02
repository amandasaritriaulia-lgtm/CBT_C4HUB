@extends('layouts.app')

@section('title', $pengumuman->judul)

@section('content')
    <div class="page-wrap">
        <article class="container card" style="max-width:820px">
            <a class="small" href="{{ route('announcements.index') }}">← Kembali ke pengumuman</a>
            <div class="divider"></div>
            <div class="detail-meta"><span class="badge">Informasi rayon</span><span class="muted small">{{ \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('d F Y') }}</span></div>
            <h1>{{ $pengumuman->judul }}</h1>
            <div class="article-content">{{ $pengumuman->konten }}</div>
        </article>
    </div>
@endsection
