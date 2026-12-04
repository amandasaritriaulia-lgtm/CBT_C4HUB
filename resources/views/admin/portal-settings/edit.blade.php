@extends('layouts.app')

@section('title', 'Konten Halaman')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading">
                <div>
                    <p class="eyebrow">Kelola konten</p>
                    <h1>Pengaturan konten halaman</h1>
                    <p class="muted small">Ubah teks yang tampil pada beranda, profil, jadwal, pengumuman, galeri, dan footer.</p>
                </div>
                <a class="button button-outline" href="{{ route('admin.dashboard') }}">Kembali ke dashboard</a>
            </div>

            <form class="card" action="{{ route('admin.portal-settings.update') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @if ($errors->any())
                    <div class="flash flash-error" style="width:100%;margin:0 0 16px"><span>!</span>{{ $errors->first() }}</div>
                @endif
                <div class="grid grid-2">
                    @foreach ($fields as $key => [$label, $maximumLength])
                        <div class="form-group">
                            <label for="setting-{{ $key }}">{{ $label }}</label>
                            @if (in_array($key, ['home_description', 'home_intro_description', 'profile_description', 'profile_vision', 'profile_missions', 'footer_description', 'schedule_description', 'announcement_description', 'gallery_description', 'home_announcement_empty', 'home_schedule_description', 'home_gallery_description', 'home_join_description', 'piket_description', 'achievement_description'], true))
                                <textarea class="form-control" id="setting-{{ $key }}" name="settings[{{ $key }}]"
                                    rows="{{ $key === 'profile_missions' ? 5 : 3 }}" maxlength="{{ $maximumLength }}"
                                    required>{{ old('settings.' . $key, $settings->get($key)) }}</textarea>
                            @else
                                <input class="form-control" id="setting-{{ $key }}" name="settings[{{ $key }}]"
                                    type="text" value="{{ old('settings.' . $key, $settings->get($key)) }}"
                                    maxlength="{{ $maximumLength }}" required>
                            @endif
                            @error('settings.' . $key)
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    @endforeach
                </div>
                <div class="form-group">
                    <label for="home_image">Gambar utama beranda (opsional)</label>
                    <input class="form-control" id="home_image" name="home_image" type="file"
                        accept="image/jpeg,image/png,image/webp">
                    <span class="muted small">JPG, PNG, atau WebP, maksimal 5 MB.</span>
                    @php
                        $currentHeroImage = $settings->get('home_image');
                        $currentHeroImageUrl = str_starts_with($currentHeroImage, 'images/')
                            ? asset($currentHeroImage)
                            : asset('storage/' . $currentHeroImage);
                    @endphp
                    <img class="form-image-preview" src="{{ $currentHeroImageUrl }}" alt="Gambar beranda saat ini">
                    @error('home_image')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-actions">
                    <button class="button button-primary" type="submit">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
