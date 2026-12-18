<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174a80">
    <title>@yield('title') - SYFA CAR RENTAL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-brand-panel" aria-label="Tentang SYFA CAR RENTAL">
            <a class="auth-brand" href="{{ route('home') }}" aria-label="Beranda SYFA CAR RENTAL">
                <span class="auth-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M4.5 19h23l-2-5.7a3 3 0 0 0-2.8-2H9.8a3 3 0 0 0-2.8 2l-2.5 5.7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M4.5 19v4a2 2 0 0 0 2 2H9m14 0h2.5a2 2 0 0 0 2-2v-4M9 19l1 2h12l1-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="22" r="1" fill="currentColor"/>
                        <circle cx="23" cy="22" r="1" fill="currentColor"/>
                    </svg>
                </span>
                <span>
                    <strong>SYFA</strong>
                    <small>CAR RENTAL</small>
                </span>
            </a>
            <div class="auth-brand-copy">
                <h1>Teman perjalanan<br>Anda yang terpercaya.</h1>
                <p>Masuk atau daftar untuk mengelola perjalanan rental mobil bersama SYFA.</p>
            </div>
        </section>

        <section class="auth-form-panel">
            <a class="auth-back" href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
            @yield('content')
        </section>
    </main>
</body>
</html>
