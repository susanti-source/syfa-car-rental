@extends('auth.layout')

@section('title', 'Registrasi Pelanggan')

@section('content')
    <div class="auth-card auth-card-register">
        <div class="auth-heading">
            <span class="auth-kicker">REGISTRASI PELANGGAN</span>
            <h2>Buat Akun Baru</h2>
            <p>Daftarkan akun untuk mulai melakukan penyewaan mobil.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="auth-form">
            @csrf

            <div class="auth-field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus>
                @error('name')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="auth-field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="auth-field">
                <label for="phone">Nomor HP</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="Contoh: 081234567890" required>
                @error('phone')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password">Password</label>
                <div class="password-control">
                    <input id="password" name="password" type="password" autocomplete="new-password" required>
                    <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Tampilkan password">Tampilkan</button>
                </div>
                @error('password')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password_confirmation">Konfirmasi password</label>
                <div class="password-control">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                    <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Tampilkan konfirmasi password">Tampilkan</button>
                </div>
            </div>

            <button type="submit" class="auth-submit">Buat Akun Pelanggan</button>
        </form>

        <p class="auth-footer-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
@endsection
