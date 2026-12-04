@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $heroImage = $portalSettings->get('home_image');
        $heroImageUrl = str_starts_with($heroImage, 'images/')
            ? asset($heroImage)
            : asset('storage/' . $heroImage);
    @endphp
    <section class="hero">
        <div class="container hero-inner">
            <div>
                <p class="eyebrow">{{ $portalSettings->get('home_eyebrow') }}</p>
                <h1>{{ $portalSettings->get('home_title') }}</h1>
                <p>{{ $portalSettings->get('home_description') }}</p>
                <div class="hero-actions">
                    <a class="button button-light" href="{{ route('announcements.index') }}">{{ $portalSettings->get('home_primary_link') }} <span aria-hidden="true">→</span></a>
                    <a class="button button-ghost" href="{{ route('profile') }}">{{ $portalSettings->get('home_secondary_link') }}</a>
                </div>
            </div>
            <div class="hero-art">
                <img class="hero-photo" src="{{ $heroImageUrl }}" alt="{{ $portalSettings->get('rayon_name') }}">
            </div>
        </div>
    </section>

    <div class="container">
        <section class="stats-strip" aria-label="Ringkasan rayon">
            @foreach ($homeStats as $stat)
                <div class="stat"><strong>{{ $stat->display_value }}</strong><span>{{ $stat->title }}</span></div>
            @endforeach
        </section>
    </div>

    <section class="section">
        <div class="container grid grid-2">
            <article class="card">
                <p class="eyebrow">{{ $portalSettings->get('home_intro_eyebrow') }}</p>
                <h2>{{ $portalSettings->get('home_intro_title') }}</h2>
                <p class="muted small">{{ $portalSettings->get('home_intro_description') }}</p>
                <a class="button button-outline" href="{{ route('profile') }}">{{ $portalSettings->get('home_intro_link') }}</a>
            </article>
            <article class="card">
                <div class="card-title">
                    <div><p class="eyebrow">{{ $portalSettings->get('home_announcement_eyebrow') }}</p><h2>{{ $portalSettings->get('home_announcement_title') }}</h2></div>
                    <a class="small" href="{{ route('announcements.index') }}">Lihat semua →</a>
                </div>
                @forelse ($pengumumans as $pengumuman)
                    <a class="list-row" href="{{ route('announcements.show', $pengumuman) }}">
                        <span class="icon-tile">i</span>
                        <span class="list-row-content"><strong>{{ $pengumuman->judul }}</strong><span>{{ \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('d M Y') }}</span></span>
                        <span class="muted" aria-hidden="true">→</span>
                    </a>
                @empty
                    <div class="empty-state"><div class="icon-tile">i</div><strong>Belum ada pengumuman</strong><p class="small">{{ $portalSettings->get('home_announcement_empty') }}</p></div>
                @endforelse
            </article>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="section-heading"><p class="eyebrow">{{ $portalSettings->get('home_explore_eyebrow') }}</p><h2>{{ $portalSettings->get('home_explore_title') }}</h2></div>
            <div class="grid grid-3">
                <a class="card" href="{{ route('schedule') }}"><div class="icon-tile">J</div><h3 style="margin:14px 0 6px">{{ $portalSettings->get('home_schedule_title') }}</h3><p class="muted small">{{ $portalSettings->get('home_schedule_description') }}</p></a>
                <a class="card" href="{{ route('gallery') }}"><div class="icon-tile">G</div><h3 style="margin:14px 0 6px">{{ $portalSettings->get('home_gallery_title') }}</h3><p class="muted small">{{ $portalSettings->get('home_gallery_description') }}</p></a>
                <a class="card" href="{{ route('register') }}"><div class="icon-tile">↗</div><h3 style="margin:14px 0 6px">{{ $portalSettings->get('home_join_title') }}</h3><p class="muted small">{{ $portalSettings->get('home_join_description') }}</p></a>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">{{ $portalSettings->get('piket_eyebrow') }}</p>
                <h2>{{ $portalSettings->get('piket_heading') }}</h2>
                <p>{{ $portalSettings->get('piket_description') }}</p>
            </div>
            @if ($piketGroups->isNotEmpty())
                <div class="grid piket-grid">
                    @foreach ($piketGroups as $hari => $anggotaPiket)
                        <article class="card">
                            <h3>{{ $hari }}</h3>
                            <ul class="list-clean">
                                @foreach ($anggotaPiket as $anggota)
                                    <li class="list-row">{{ $anggota->subtitle }}</li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><strong>Jadwal piket belum tersedia</strong></div>
            @endif
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">{{ $portalSettings->get('achievement_eyebrow') }}</p>
                <h2>{{ $portalSettings->get('achievement_heading') }}</h2>
                <p>{{ $portalSettings->get('achievement_description') }}</p>
            </div>
            @if ($prestasi->isNotEmpty())
                <div class="grid grid-3">
                    @foreach ($prestasi as $item)
                        <article class="card">
                            @if ($item->image)
                                <img class="form-image-preview" src="{{ asset('storage/' . $item->image) }}"
                                    alt="{{ $item->title }}">
                            @endif
                            @if ($item->subtitle)
                                <span class="badge">{{ $item->subtitle }}</span>
                            @endif
                            <h3>{{ $item->title }}</h3>
                            <p class="muted small">{{ $item->content }}</p>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><strong>Belum ada prestasi yang ditambahkan</strong></div>
            @endif
        </div>
    </section>
@endsection
