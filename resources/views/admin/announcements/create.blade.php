@extends('layouts.app')

@section('title', 'Tambah Pengumuman')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">Kelola konten</p><h1>Tambah pengumuman</h1><p class="muted small">Isi informasi yang ingin dibagikan kepada siswa.</p></div></div>
            @include('admin.announcements._form', ['action' => route('admin.announcements.store'), 'method' => 'POST', 'submitLabel' => 'Simpan pengumuman'])
        </div>
    </div>
@endsection
