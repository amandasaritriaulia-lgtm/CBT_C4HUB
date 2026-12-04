@extends('layouts.app')

@section('title', 'Tambah ' . $sectionLabel)

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Kelola konten rayon</p>
                    <h1>Tambah {{ $sectionLabel }}</h1>
                </div>
            </div>
            @include('admin.portal-content._form', [
                'action' => route('admin.portal-content.store', $section),
                'method' => 'POST',
                'submitLabel' => 'Simpan data',
                'portalContent' => null,
            ])
        </div>
    </div>
@endsection
