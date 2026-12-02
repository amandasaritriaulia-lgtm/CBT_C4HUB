@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')
    <div class="page-wrap">
        <div class="container">
            <div class="page-heading"><div><p class="eyebrow">Keamanan akun</p><h1>Ubah password</h1><p class="muted small">Gunakan password yang kuat dan tidak mudah ditebak.</p></div></div>
            <form class="card" style="max-width:620px" action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group"><label for="current_password">Password saat ini</label><input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>@error('current_password')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label for="password">Password baru</label><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>@error('password')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label for="password_confirmation">Konfirmasi password baru</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></div>
                <button class="button button-primary" type="submit">Simpan password</button>
            </form>
        </div>
    </div>
@endsection
