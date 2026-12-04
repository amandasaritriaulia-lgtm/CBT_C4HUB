@extends('layouts.app')

@section('title', 'Edit ' . $sectionLabel)

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Kelola konten rayon</p>
                    <h1>Edit {{ $sectionLabel }}</h1>
                </div>
            </div>
            @include('admin.portal-content._form', [
                'action' => route('admin.portal-content.update', [$section, $portalContent]),
                'method' => 'PUT',
                'submitLabel' => 'Simpan perubahan',
                'portalContent' => $portalContent,
            ])
        </div>
    </div>
@endsection
