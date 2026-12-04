@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">{{ $portalSettings->get('announcement_eyebrow') }}</p><h1>{{ $portalSettings->get('announcement_title') }}</h1><p class="muted small">{{ $portalSettings->get('announcement_description') }}</p></div></div>
            @forelse ($pengumumans as $pengumuman)
                <article class="card" style="margin-bottom:13px">
                    <div class="detail-meta"><span class="badge">Pengumuman</span><span class="muted small">{{ \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('d F Y') }}</span></div>
                    <h2 style="margin-bottom:7px"><a href="{{ route('announcements.show', $pengumuman) }}">{{ $pengumuman->judul }}</a></h2>
                    <p class="muted small">{{ \Illuminate\Support\Str::limit($pengumuman->konten, 180) }}</p>
                    <a class="small" href="{{ route('announcements.show', $pengumuman) }}">Baca selengkapnya →</a>
                </article>
            @empty
                <div class="empty-state"><div class="icon-tile">i</div><strong>Belum ada pengumuman</strong><p class="small">Informasi baru akan ditampilkan di halaman ini.</p></div>
            @endforelse
            @if ($pengumumans->hasPages())
                <div class="pagination">{{ $pengumumans->links() }}</div>
            @endif
        </div>
    </div>
@endsection
