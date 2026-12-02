@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="auth-shell">
        <section class="auth-card">
            <div class="auth-brand"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">C4</span><span>C4 <strong>HUB</strong></span></a></div>
            <h1>Buat akun C4 Hub</h1>
            <p class="auth-subtitle">Daftar untuk terhubung dengan kegiatan Rayon Cibedug 4.</p>
            @if ($errors->any())
                <div class="flash flash-error" style="width:100%;margin:0 0 16px"><span>!</span>{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="form-group"><label for="name">Nama lengkap</label><input class="form-control" id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>@error('name')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>@error('email')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label for="username">Username</label><input class="form-control" id="username" name="username" type="text" value="{{ old('username') }}" minlength="4" maxlength="20" pattern="[A-Za-z0-9_-]+" autocomplete="username" required>@error('username')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label for="password">Password</label><input class="form-control" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>@error('password')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label for="password_confirmation">Konfirmasi password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required></div>
                <button class="button button-primary button-block" type="submit">Buat akun</button>
            </form>
            <p class="auth-footer">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </section>
    </div>
@endsection
