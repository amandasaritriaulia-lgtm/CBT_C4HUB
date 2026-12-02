@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="auth-shell">
        <section class="auth-card">
            <div class="auth-brand"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">C4</span><span>C4 <strong>HUB</strong></span></a></div>
            <h1>Selamat datang kembali</h1>
            <p class="auth-subtitle">Masuk untuk melanjutkan ke C4 Hub.</p>
            @if ($errors->any())
                <div class="flash flash-error" style="width:100%;margin:0 0 16px"><span>!</span>{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group"><label for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>@error('email')<span class="form-error">{{ $message }}</span>@enderror</div>
                <div class="form-group"><label for="password">Password</label><input class="form-control" id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required></div>
                <label class="form-check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="button button-primary button-block" type="submit">Login</button>
            </form>
            <p class="auth-footer">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
        </section>
    </div>
@endsection
