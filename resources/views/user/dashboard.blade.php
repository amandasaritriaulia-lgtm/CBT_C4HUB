@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <section class="dashboard-welcome">
                <p class="eyebrow">Dashboard siswa</p>
                <h1>Halo, {{ Auth::user()->name }}!</h1>
                <p>Selamat datang kembali di C4 Hub. Temukan informasi rayon dan kegiatan terbaru di sini.</p>
            </section>

            <section class="grid grid-3" style="margin-top:18px">
                <article class="card metric-card"><div class="icon-tile">P</div><div><strong>{{ \App\Models\Pengumuman::count() }}</strong><span>Pengumuman rayon</span></div></article>
                <article class="card metric-card"><div class="icon-tile">J</div><div><strong>{{ $jumlahJadwal }}</strong><span>Jadwal mendatang</span></div></article>
                <article class="card metric-card"><div class="icon-tile">G</div><div><strong>{{ $jumlahFotoGaleri }}</strong><span>Dokumentasi galeri</span></div></article>
            </section>

            <section class="grid grid-2" style="margin-top:22px">
                <article class="card">
                    <div class="card-title"><h2>Pengumuman terbaru</h2><a class="small" href="{{ route('announcements.index') }}">Lihat semua →</a></div>
                    @forelse ($pengumumans as $pengumuman)
                        <a class="list-row" href="{{ route('announcements.show', $pengumuman) }}">
                            <span class="icon-tile">i</span>
                            <span class="list-row-content"><strong>{{ $pengumuman->judul }}</strong><span>{{ \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('d M Y') }}</span></span>
                            <span aria-hidden="true">→</span>
                        </a>
                    @empty
                        <div class="empty-state"><div class="icon-tile">i</div><strong>Belum ada pengumuman</strong><p class="small">Cek kembali nanti untuk kabar terbaru.</p></div>
                    @endforelse
                </article>
                <article class="card">
                    <div class="card-title"><h2>Kegiatan terdekat</h2><a class="small" href="{{ route('schedule') }}">Lihat jadwal →</a></div>
                    @forelse ($jadwalKegiatans as $jadwalKegiatan)
                        <div class="schedule-card list-row">
                            <span class="date-chip"><strong>{{ $jadwalKegiatan->tanggal->format('d') }}</strong><span>{{ $jadwalKegiatan->tanggal->translatedFormat('M') }}</span></span>
                            <div><h3>{{ $jadwalKegiatan->judul }}</h3><p>{{ \Illuminate\Support\Carbon::parse($jadwalKegiatan->waktu_mulai)->format('H:i') }}@if ($jadwalKegiatan->waktu_selesai)–{{ \Illuminate\Support\Carbon::parse($jadwalKegiatan->waktu_selesai)->format('H:i') }}@endif · {{ $jadwalKegiatan->lokasi }}</p></div>
                        </div>
                    @empty
                        <div class="empty-state"><div class="icon-tile">J</div><strong>Belum ada jadwal</strong><p class="small">Jadwal kegiatan akan muncul di sini.</p></div>
                    @endforelse
                </article>
            </section>

            <section class="grid grid-2" style="margin-top:22px">
                <a class="card" href="{{ route('profile') }}"><p class="eyebrow">Akun saya</p><h3>{{ Auth::user()->name }}</h3><p class="muted small">{{ Auth::user()->email }}</p><span class="small">Lihat profil →</span></a>
                <a class="card" href="{{ route('password.edit') }}"><p class="eyebrow">Keamanan</p><h3>Perbarui password</h3><p class="muted small">Jaga akunmu tetap aman dengan password yang kuat.</p><span class="small">Ubah password →</span></a>
            </section>

        </div>
    </div>
@endsection
