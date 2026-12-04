@extends('layouts.app')

@section('title', 'Profil Rayon')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <section class="profile-banner">
                <p class="eyebrow">{{ $portalSettings->get('profile_eyebrow') }}</p>
                <h1>{{ $portalSettings->get('profile_title') }}</h1>
                <p>{{ $portalSettings->get('profile_description') }}</p>
            </section>
            <section class="grid grid-2" style="margin-top:20px">
                <article class="card">
                    <div class="icon-tile">V</div>
                    <h2 style="margin:15px 0 8px">{{ $portalSettings->get('profile_vision_title') }}</h2>
                    <p class="muted">{{ $portalSettings->get('profile_vision') }}</p>
                </article>
                <article class="card">
                    <div class="icon-tile">M</div>
                    <h2 style="margin:15px 0 8px">{{ $portalSettings->get('profile_mission_title') }}</h2>
                    <ul class="list-clean muted small">
                        @foreach (preg_split('/\r\n|\r|\n/', $portalSettings->get('profile_missions', '')) as $mission)
                            @if (trim($mission) !== '')
                                <li class="list-row">{{ $mission }}</li>
                            @endif
                        @endforeach
                    </ul>
                </article>
            </section>
            <section class="section">
                <div class="section-heading">
                    <p class="eyebrow">{{ $portalSettings->get('profile_team_eyebrow') }}</p>
                    <h2>{{ $portalSettings->get('profile_team_heading') }}</h2>
                </div>
                <div class="grid grid-3">
                    @forelse ($pengurus as $anggota)
                        <article class="card">
                            @if ($anggota->image)
                                <img class="form-image-preview" src="{{ asset('storage/' . $anggota->image) }}"
                                    alt="{{ $anggota->subtitle ?: $anggota->title }}">
                            @else
                                <div class="icon-tile">{{ strtoupper(substr($anggota->title, 0, 1)) }}</div>
                            @endif
                            <h3 style="margin:13px 0 5px">{{ $anggota->title }}</h3>
                            @if ($anggota->subtitle)
                                <p><strong>{{ $anggota->subtitle }}</strong></p>
                            @endif
                            <p class="muted small">{{ $anggota->content }}</p>
                        </article>
                    @empty
                        <div class="empty-state"><strong>Data pengurus belum tersedia</strong></div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
