@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Area administrator</p>
                    <h1>Dashboard admin</h1>
                    <p class="muted small">Kelola informasi yang tampil untuk keluarga Rayon Cibedug 4.</p>
                </div>
                <div class="form-actions admin-actions">
                    <a class="button button-outline" href="{{ route('admin.portal-settings.edit') }}">Konten halaman</a>
                    <a class="button button-outline" href="{{ route('admin.schedule.index') }}">Kelola jadwal</a>
                    <a class="button button-outline" href="{{ route('admin.gallery.index') }}">Kelola galeri</a>
                    <a class="button button-primary" href="{{ route('admin.announcements.create') }}">+ Tambah pengumuman</a>
                </div>
            </div>

            <section class="grid grid-4" style="margin-bottom:22px">
                <article class="card metric-card">
                    <div class="icon-tile">P</div>
                    <div><strong>{{ $totalPengumuman }}</strong><span>Total pengumuman</span></div>
                </article>
                <article class="card metric-card">
                    <div class="icon-tile">S</div>
                    <div><strong>{{ $totalSiswa }}</strong><span>Akun siswa</span></div>
                </article>
                <article class="card metric-card">
                    <div class="icon-tile">J</div>
                    <div><strong>{{ $totalJadwal }}</strong><span>Jadwal kegiatan</span></div>
                </article>
                <article class="card metric-card">
                    <div class="icon-tile">G</div>
                    <div><strong>{{ $totalFotoGaleri }}</strong><span>Foto galeri</span></div>
                </article>
            </section>

            <section class="card">
                <div class="card-title">
                    <div>
                        <p class="eyebrow">Konten portal</p>
                        <h2>Data pengumuman</h2>
                    </div><a class="button button-outline button-small" href="{{ route('announcements.index') }}">Lihat
                        halaman publik</a>
                </div>
                @if ($pengumumans->isEmpty())
                    <div class="empty-state">
                        <div class="icon-tile">P</div><strong>Belum ada pengumuman</strong>
                        <p class="small">Buat pengumuman pertama untuk ditampilkan di portal.</p><a
                            class="button button-primary button-small"
                            href="{{ route('admin.announcements.create') }}">Tambah pengumuman</a>
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Tanggal</th>
                                    <th>Ringkasan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengumumans as $pengumuman)
                                    <tr>
                                        <td><strong>{{ $pengumuman->judul }}</strong></td>
                                        <td>{{ \Illuminate\Support\Carbon::parse($pengumuman->tanggal)->format('d M Y') }}
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($pengumuman->konten, 55) }}</td>
                                        <td>
                                            <div class="table-actions">
                                                <a class="button button-outline"
                                                    href="{{ route('admin.announcements.edit', $pengumuman) }}">Edit</a>
                                                <form class="inline-form"
                                                    action="{{ route('admin.announcements.destroy', $pengumuman) }}"
                                                    method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="button button-danger" type="submit">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($pengumumans->hasPages())
                        <div class="pagination">{{ $pengumumans->links() }}</div>
                    @endif
                @endif
            </section>

            <section class="grid grid-3" style="margin-top:20px">
                <a class="card card-link" href="{{ route('admin.portal-content.index', 'statistik') }}">
                    <p class="eyebrow">Beranda</p>
                    <h3>Kelola statistik</h3>
                    <p class="muted small">Ubah nilai dan label ringkasan beranda.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
                <a class="card card-link" href="{{ route('admin.portal-content.index', 'piket') }}">
                    <p class="eyebrow">Kedisiplinan</p>
                    <h3>Kelola jadwal piket</h3>
                    <p class="muted small">Atur hari piket serta nama petugasnya.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
                <a class="card card-link" href="{{ route('admin.portal-content.index', 'pengurus') }}">
                    <p class="eyebrow">Profil rayon</p>
                    <h3>Kelola tim rayon</h3>
                    <p class="muted small">Perbarui nama, jabatan, keterangan, dan foto pengurus.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
                <a class="card card-link" href="{{ route('admin.portal-content.index', 'prestasi') }}">
                    <p class="eyebrow">Apresiasi dan karya</p>
                    <h3>Kelola prestasi</h3>
                    <p class="muted small">Tambahkan prestasi dan foto untuk beranda.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
                <a class="card card-link" href="{{ route('admin.announcements.create') }}">
                    <p class="eyebrow">Kelola konten</p>
                    <h3>Tambah pengumuman</h3>
                    <p class="muted small">Bagikan agenda dan kabar baru untuk siswa.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
                <a class="card card-link" href="{{ route('admin.schedule.index') }}">
                    <p class="eyebrow">Kelola kegiatan</p>
                    <h3>Atur jadwal rayon</h3>
                    <p class="muted small">Tambah, ubah, atau hapus jadwal yang ditampilkan kepada siswa.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
                <a class="card card-link" href="{{ route('admin.gallery.index') }}">
                    <p class="eyebrow">Dokumentasi rayon</p>
                    <h3>Kelola foto galeri</h3>
                    <p class="muted small">Tambahkan, ubah, atau hapus foto di halaman galeri.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
            </section>
            <section class="grid grid-2" style="margin-top:18px">
                <a class="card card-link" href="{{ route('admin.portal-settings.edit') }}">
                    <p class="eyebrow">Konten situs</p>
                    <h3>Ubah teks dan gambar halaman</h3>
                    <p class="muted small">Atur judul, deskripsi, navigasi, visi-misi, dan foto utama.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
                <a class="card card-link" href="{{ route('password.edit') }}">
                    <p class="eyebrow">Akun admin</p>
                    <h3>Ubah password</h3>
                    <p class="muted small">Perbarui keamanan akun administrator.</p>
                    <span class="card-link-action">Buka halaman →</span>
                </a>
            </section>
        </div>
    </div>
@endsection
