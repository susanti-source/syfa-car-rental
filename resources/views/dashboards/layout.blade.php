<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174a80">
    <title>@yield('title') - SYFA CAR RENTAL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-page">
    <aside class="dashboard-sidebar">
        <a class="dashboard-brand" href="{{ route('dashboard') }}" aria-label="Dashboard SYFA CAR RENTAL">
            <span class="dashboard-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none">
                    <path d="M4.5 19h23l-2-5.7a3 3 0 0 0-2.8-2H9.8a3 3 0 0 0-2.8 2l-2.5 5.7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M4.5 19v4a2 2 0 0 0 2 2H9m14 0h2.5a2 2 0 0 0 2-2v-4" stroke="currentColor" stroke-width="1.8"/>
                </svg>
            </span>
            <span>
                <strong>SYFA</strong>
                <small>CAR RENTAL</small>
            </span>
        </a>

        <nav class="dashboard-nav" aria-label="Navigasi dashboard">
            <a class="is-active" href="{{ route('dashboard') }}">
                <span aria-hidden="true">▦</span>
                Dashboard
            </a>
        </nav>

        <button type="button" class="dashboard-profile" data-logout-open>
            <span class="dashboard-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span>
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ ucfirst(auth()->user()->role) }}</small>
            </span>
        </button>
    </aside>

    <div class="dashboard-workspace">
        <header class="dashboard-topbar">
            <div>
                <span>SYFA CAR RENTAL</span>
                <strong>@yield('title')</strong>
            </div>
            <button type="button" class="dashboard-logout-button" data-logout-open>Logout</button>
        </header>

        <main class="dashboard-content">
            @yield('content')
        </main>
    </div>

    <div class="logout-modal" role="dialog" aria-modal="true" aria-labelledby="logout-title" hidden data-logout-modal>
        <div class="logout-modal-card">
            <h2 id="logout-title">Konfirmasi Logout</h2>
            <p>Apakah Anda yakin ingin keluar dari akun ini?</p>
            <div class="logout-modal-actions">
                <button type="button" class="logout-cancel" data-logout-close>Batal</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-confirm">Ya, Logout</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
