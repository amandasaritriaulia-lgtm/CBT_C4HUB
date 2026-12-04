@extends('layouts.app')

@section('title', 'Edit Foto Galeri')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Dokumentasi rayon</p>
                    <h1>Edit foto galeri</h1>
                    <p class="muted small">Perbarui informasi atau ganti foto yang ditampilkan.</p>
                </div>
            </div>
            @include('admin.gallery._form', [
                'action' => route('admin.gallery.update', $fotoGaleri),
                'method' => 'PUT',
                'submitLabel' => 'Simpan perubahan',
                'fotoGaleri' => $fotoGaleri,
            ])
        </div>
    </div>
@endsection
