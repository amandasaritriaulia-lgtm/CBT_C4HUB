@extends('layouts.app')

@section('title', 'Tambah Foto Galeri')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Dokumentasi rayon</p>
                    <h1>Tambah foto galeri</h1>
                    <p class="muted small">Foto yang disimpan akan ditampilkan di halaman galeri.</p>
                </div>
            </div>
            @include('admin.gallery._form', [
                'action' => route('admin.gallery.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan foto',
            ])
        </div>
    </div>
@endsection
