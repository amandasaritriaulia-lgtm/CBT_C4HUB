@extends('layouts.app')

@section('title', 'Edit Pengumuman')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">Kelola konten</p><h1>Edit pengumuman</h1><p class="muted small">Perbarui informasi yang tampil di portal.</p></div></div>
            @include('admin.announcements._form', ['action' => route('admin.announcements.update', $pengumuman), 'method' => 'PUT', 'submitLabel' => 'Simpan perubahan'])
        </div>
    </div>
@endsection
