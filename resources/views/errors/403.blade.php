@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="page-wrap">
        <div class="container empty-state" style="max-width:620px">
            <div class="icon-tile">!</div>
            <p class="eyebrow">403 · Akses ditolak</p>
            <h1>Halaman ini tidak tersedia untuk akunmu</h1>
            <p>Kamu tidak memiliki izin untuk membuka halaman tersebut.</p>
            <a class="button button-primary" href="{{ route('home') }}">Kembali ke beranda</a>
        </div>
    </div>
@endsection
