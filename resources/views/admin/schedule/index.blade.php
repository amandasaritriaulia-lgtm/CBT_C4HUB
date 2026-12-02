@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div><p class="eyebrow">Area administrator</p><h1>Kelola jadwal kegiatan</h1><p class="muted small">Jadwal di sini juga ditampilkan kepada siswa.</p></div>
                <div class="form-actions">
                    <a class="button button-primary" href="{{ route('admin.schedule.create') }}">+ Tambah jadwal</a>
                </div>
            </div>
            @if ($jadwalKegiatans->isEmpty())
                <div class="empty-state"><div class="icon-tile">J</div><strong>Belum ada jadwal kegiatan</strong><p class="small">Tambahkan agenda pertama untuk ditampilkan di halaman publik.</p><a class="button button-primary button-small" href="{{ route('admin.schedule.create') }}">Tambah jadwal</a></div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Kegiatan</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th>Kategori</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($jadwalKegiatans as $jadwalKegiatan)
                                <tr>
                                    <td><strong>{{ $jadwalKegiatan->judul }}</strong></td>
                                    <td>{{ $jadwalKegiatan->tanggal->format('d M Y') }}</td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($jadwalKegiatan->waktu_mulai)->format('H:i') }}@if ($jadwalKegiatan->waktu_selesai)–{{ \Illuminate\Support\Carbon::parse($jadwalKegiatan->waktu_selesai)->format('H:i') }}@endif</td>
                                    <td>{{ $jadwalKegiatan->lokasi }}</td>
                                    <td><span class="badge">{{ $jadwalKegiatan->kategori }}</span></td>
                                    <td><div class="table-actions">
                                        <a class="button button-outline" href="{{ route('admin.schedule.edit', $jadwalKegiatan) }}">Edit</a>
                                        <form class="inline-form" action="{{ route('admin.schedule.destroy', $jadwalKegiatan) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="submit">Hapus</button>
                                        </form>
                                    </div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($jadwalKegiatans->hasPages())
                    <div class="pagination">{{ $jadwalKegiatans->links() }}</div>
                @endif
            @endif
        </div>
    </div>
@endsection
