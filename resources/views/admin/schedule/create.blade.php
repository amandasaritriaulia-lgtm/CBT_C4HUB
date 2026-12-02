@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">Kelola kegiatan</p><h1>Tambah jadwal</h1><p class="muted small">Jadwal yang disimpan akan langsung tampil di halaman publik.</p></div></div>
            @include('admin.schedule._form', ['action' => route('admin.schedule.store'), 'method' => 'POST', 'submitLabel' => 'Simpan jadwal', 'jadwalKegiatan' => null])
        </div>
    </div>
@endsection
