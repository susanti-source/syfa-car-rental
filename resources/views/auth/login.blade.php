@extends('auth.layout')

@section('title', 'Login')

@section('content')
    <div class="auth-card">
        <div class="auth-heading">
            <span class="auth-kicker">AKUN SYFA</span>
            <h2>Masuk ke Akun Anda</h2>
            <p>Gunakan email dan password yang telah terdaftar.</p>
        </div>

        @if (session('status'))
            <div class="auth-alert auth-alert-success" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf

            <div class="auth-field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password">Password</label>
                <div class="password-control">
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Tampilkan password">Tampilkan</button>
                </div>
                @error('password')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="auth-submit">Masuk</button>
        </form>

        <p class="auth-footer-link">Belum punya akun Pelanggan? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    </div>
@endsection
