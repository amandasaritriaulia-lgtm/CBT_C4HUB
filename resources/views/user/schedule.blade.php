@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div><p class="eyebrow">{{ $portalSettings->get('schedule_eyebrow') }}</p><h1>{{ $portalSettings->get('schedule_title') }}</h1><p class="muted small">{{ $portalSettings->get('schedule_description') }}</p></div>
                @auth
                    @if (strtolower(Auth::user()->role) === 'admin')
                        <a class="button button-primary" href="{{ route('admin.schedule.index') }}">Kelola jadwal</a>
                    @endif
                @endauth
            </div>
            @forelse ($jadwalKegiatans as $jadwalKegiatan)
                <article class="card schedule-card schedule-card-detail">
                    <span class="date-chip"><strong>{{ $jadwalKegiatan->tanggal->format('d') }}</strong><span>{{ $jadwalKegiatan->tanggal->translatedFormat('M') }}</span></span>
                    <div class="schedule-main">
                        <h3>{{ $jadwalKegiatan->judul }}</h3>
                        <p>{{ \Illuminate\Support\Carbon::parse($jadwalKegiatan->waktu_mulai)->format('H:i') }}@if ($jadwalKegiatan->waktu_selesai)–{{ \Illuminate\Support\Carbon::parse($jadwalKegiatan->waktu_selesai)->format('H:i') }}@endif · {{ $jadwalKegiatan->lokasi }}</p>
                        <p class="small muted">
                            {{ $jadwalKegiatan->kategori }}
                        </p>
                        @if ($jadwalKegiatan->deskripsi)
                            <p class="schedule-description">{{ $jadwalKegiatan->deskripsi }}</p>
                        @endif
                    </div>
                    <span class="badge">{{ $jadwalKegiatan->kategori }}</span>
                </article>
            @empty
                <div class="empty-state"><div class="icon-tile">J</div><strong>Belum ada jadwal kegiatan</strong><p class="small">Jadwal baru akan ditampilkan di halaman ini.</p></div>
            @endforelse
            @if ($jadwalKegiatans->hasPages())
                <div class="pagination">{{ $jadwalKegiatans->links() }}</div>
            @endif
        </div>
    </div>
@endsection
