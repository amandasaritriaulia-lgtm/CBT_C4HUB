@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <div class="page-wrap">
        <div class="container empty-state" style="max-width:620px">
            <div class="icon-tile">?</div>
            <p class="eyebrow">404 · Halaman tidak ditemukan</p>
            <h1>Sepertinya kamu tersesat</h1>
            <p>Halaman yang dicari tidak tersedia atau alamatnya sudah berubah.</p>
            <a class="button button-primary" href="{{ route('home') }}">Kembali ke beranda</a>
        </div>
    </div>
@endsection
