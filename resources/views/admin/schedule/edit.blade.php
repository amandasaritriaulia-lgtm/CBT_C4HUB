@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">Kelola kegiatan</p><h1>Edit jadwal</h1><p class="muted small">Perubahan akan langsung terlihat di halaman jadwal.</p></div></div>
            @include('admin.schedule._form', ['action' => route('admin.schedule.update', $jadwalKegiatan), 'method' => 'PUT', 'submitLabel' => 'Simpan perubahan'])
        </div>
    </div>
@endsection
