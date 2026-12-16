<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Syfa Rental Mobil menyediakan pilihan kendaraan untuk membantu memenuhi kebutuhan perjalanan Anda dengan proses penyewaan yang mudah dan praktis.">
        <meta name="theme-color" content="#f5faff">

        <title>SYFA CAR RENTAL | Teman Perjalanan Anda</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <a class="skip-link" href="#konten">Lewati ke konten</a>

        <header class="site-header">
            <div class="container nav-container">
                <a class="brand" href="{{ route('home') }}" aria-label="SYFA CAR RENTAL - Beranda">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 32 32" fill="none">
                            <path d="M5 19.5h22l-2.2-6.1a3 3 0 0 0-2.8-2H10a3 3 0 0 0-2.8 2L5 19.5Z" fill="currentColor" opacity=".18"/>
                            <path d="M5 19.5h22l-2.2-6.1a3 3 0 0 0-2.8-2H10a3 3 0 0 0-2.8 2L5 19.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M4.5 19.5v5h3m17 0h3v-5M8 24.5h16M8 19.5l1 2h14l1-2M10.5 15h11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="9" cy="21.5" r="1" fill="currentColor"/>
                            <circle cx="23" cy="21.5" r="1" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="brand-copy">
                        <span class="brand-name">SYFA</span>
                        <span class="brand-caption">CAR RENTAL</span>
                    </span>
                </a>

                <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-nav" aria-expanded="false" data-nav-toggle>
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <nav class="main-nav" id="main-nav" aria-label="Navigasi utama" data-main-nav>
                    <a class="nav-link is-active" href="#beranda" aria-current="page">Beranda</a>
                    <a class="nav-link" href="#mobil">Mobil</a>
                    <a class="nav-link" href="#cara-sewa">Cara Sewa</a>
                    <a class="nav-link" href="#kontak">Kontak</a>
                    @if (Route::has('login'))
                        <a class="button button-login mobile-login" href="{{ route('login') }}">Login</a>
                    @else
                        <span class="button button-login mobile-login is-unavailable" aria-disabled="true" title="Halaman login belum tersedia.">Login</span>
                    @endif
                </nav>

                @if (Route::has('login'))
                    <a class="button button-login desktop-login" href="{{ route('login') }}">Login</a>
                @else
                    <span class="button button-login desktop-login is-unavailable" aria-disabled="true" title="Halaman login belum tersedia.">Login</span>
                @endif
            </div>
        </header>

        <main id="konten">
            <section class="hero-section" id="beranda" aria-labelledby="hero-title">
                <div class="container hero-layout">
                    <div class="hero-copy">
                        <span class="eyebrow"><span class="eyebrow-dot"></span> SYFA CAR RENTAL</span>
                        <h1 id="hero-title">Temukan Mobil Terbaik untuk <span>Perjalanan Anda</span></h1>
                        <p>Syfa Rental Mobil menyediakan pilihan kendaraan untuk membantu memenuhi kebutuhan perjalanan Anda dengan proses penyewaan yang mudah dan praktis.</p>
                        <div class="hero-actions">
                            <a class="button button-primary" href="#mobil">
                                Lihat Daftar Mobil
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            @if (Route::has('bookings.create'))
                                <a class="button button-secondary" href="{{ route('bookings.create') }}">Sewa Sekarang</a>
                            @else
                                <button class="button button-secondary is-unavailable" type="button" disabled title="Pemesanan online belum tersedia.">Sewa Sekarang</button>
                            @endif
                        </div>
                        <div class="hero-note">
                            <span class="hero-note-icon" aria-hidden="true">
                                <svg viewBox="0 0 20 20" fill="none">
                                    <path d="m5 10 3.2 3.2L15.5 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            Temukan kendaraan yang sesuai dengan kebutuhan perjalanan Anda.
                        </div>
                    </div>

                    <div class="hero-visual">
                        <div class="hero-image-frame">
                            <div class="image-glow" aria-hidden="true"></div>
                            <img
                                class="hero-car"
                                src="{{ asset('images/syfa-rental-hero.png') }}"
                                alt="Mobil Mitsubishi Pajero Sport berwarna putih"
                                width="738"
                                height="414"
                                fetchpriority="high"
                            >
                            <span class="image-label"><span></span> Bersiap untuk perjalanan</span>
                        </div>
                        <span class="hero-orbit hero-orbit-one" aria-hidden="true"></span>
                        <span class="hero-orbit hero-orbit-two" aria-hidden="true"></span>
                    </div>
                </div>
                <div class="hero-bottom-shape" aria-hidden="true"></div>
            </section>

            <section class="section fleet-section" id="mobil" aria-labelledby="fleet-title">
                <div class="container">
                    <div class="section-heading">
                        <span class="eyebrow">JELAJAHI PILIHAN</span>
                        <h2 id="fleet-title">Pilihan Mobil Kami</h2>
                        <p>Temukan kendaraan yang sesuai dengan kebutuhan perjalanan Anda.</p>
                    </div>

                    <div class="fleet-empty">
                        <div class="empty-illustration" aria-hidden="true">
                            <span class="empty-sun"></span>
                            <svg viewBox="0 0 120 76" fill="none">
                                <path d="M15 49.5h90l-8.6-22.1a8 8 0 0 0-7.5-5.2H36.1a8 8 0 0 0-7.5 5.2L20 42.8h-5v6.7Z" fill="#d9edff" stroke="#4389c4" stroke-width="2.5" stroke-linejoin="round"/>
                                <path d="M28.5 34h17V24.5h-9.4a6 6 0 0 0-5.6 3.8L28.5 34Zm22 0h34.8l-3.7-9.5H50.5V34Z" fill="#f8fcff" stroke="#4389c4" stroke-width="2.5" stroke-linejoin="round"/>
                                <path d="M20 43h8m64 0h8M31 49.5a7 7 0 1 0 14 0m28 0a7 7 0 1 0 14 0" stroke="#4389c4" stroke-width="2.5" stroke-linecap="round"/>
                                <circle cx="38" cy="50" r="2" fill="#4389c4"/>
                                <circle cx="80" cy="50" r="2" fill="#4389c4"/>
                            </svg>
                            <span class="empty-road"></span>
                        </div>
                        <h3>Daftar kendaraan sedang disiapkan</h3>
                        <p>Informasi mobil akan ditampilkan di sini setelah data kendaraan tersedia.</p>
                    </div>
                </div>
            </section>

            <section class="section steps-section" id="cara-sewa" aria-labelledby="steps-title">
                <div class="container">
                    <div class="section-heading">
                        <span class="eyebrow">MUDAH DIPAHAMI</span>
                        <h2 id="steps-title">Bagaimana Cara Menyewa Mobil?</h2>
                        <p>Gambaran umum tahapan penyewaan di Syfa Rental Mobil.</p>
                    </div>

                    <div class="steps-grid">
                        <article class="step-card">
                            <span class="step-number">01</span>
                            <span class="step-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <path d="M5 19.5h22l-2.2-6.1a3 3 0 0 0-2.8-2H10a3 3 0 0 0-2.8 2L5 19.5ZM4.5 19.5v5h3m17 0h3v-5M8 24.5h16M8 19.5l1 2h14l1-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="9" cy="21.5" r="1" fill="currentColor"/>
                                    <circle cx="23" cy="21.5" r="1" fill="currentColor"/>
                                </svg>
                            </span>
                            <h3>Pilih Mobil</h3>
                            <p>Lihat pilihan kendaraan yang tersedia dan sesuaikan dengan kebutuhan perjalanan.</p>
                        </article>
                        <article class="step-card">
                            <span class="step-number">02</span>
                            <span class="step-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <rect x="6" y="8" width="20" height="19" rx="3" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M11 5v6m10-6v6M6 14h20m-15 5h4m-4 4h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <h3>Lakukan Pemesanan</h3>
                            <p>Tentukan kendaraan dan tanggal penyewaan sesuai rencana Anda.</p>
                        </article>
                        <article class="step-card">
                            <span class="step-number">03</span>
                            <span class="step-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <rect x="4.5" y="8" width="23" height="17" rx="3" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M5 13h22m-17 7h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <h3>Proses Pembayaran</h3>
                            <p>Dapatkan informasi pembayaran sesuai dengan proses yang berlaku.</p>
                        </article>
                        <article class="step-card">
                            <span class="step-number">04</span>
                            <span class="step-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <path d="M16 27s8-7.1 8-14a8 8 0 1 0-16 0c0 6.9 8 14 8 14Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <circle cx="16" cy="13" r="2.7" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                            </span>
                            <h3>Pengambilan Mobil</h3>
                            <p>Ikuti informasi jadwal pengambilan kendaraan yang telah disepakati.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section benefits-section" aria-labelledby="benefits-title">
                <div class="container">
                    <div class="section-heading">
                        <span class="eyebrow">KENALI SYFA</span>
                        <h2 id="benefits-title">Mengapa Memilih Syfa Rental Mobil?</h2>
                        <p>Informasi penyewaan yang disajikan dengan lebih jelas dan terstruktur.</p>
                    </div>

                    <div class="benefits-grid">
                        <article class="benefit-card">
                            <span class="benefit-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <circle cx="14" cy="14" r="8" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="m20 20 6 6M11 14h6m-3-3v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <h3>Informasi Mudah Diakses</h3>
                            <p>Informasi kendaraan disusun agar lebih mudah ditemukan dan dipahami.</p>
                        </article>
                        <article class="benefit-card">
                            <span class="benefit-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <path d="M8 7h16a2 2 0 0 1 2 2v17l-3.5-2-3.5 2-3.5-2-3.5 2L8 24V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M12 12h8m-8 5h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <h3>Pemesanan Lebih Praktis</h3>
                            <p>Alur penyewaan dijelaskan dalam tahapan yang sederhana.</p>
                        </article>
                        <article class="benefit-card">
                            <span class="benefit-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <path d="M7 6h18v21H7zM11 11h10m-10 5h10m-10 5h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <h3>Informasi Terstruktur</h3>
                            <p>Detail penyewaan dapat disampaikan dengan lebih rapi dan terarah.</p>
                        </article>
                        <article class="benefit-card">
                            <span class="benefit-icon" aria-hidden="true">
                                <svg viewBox="0 0 32 32" fill="none">
                                    <path d="M25 15.3a9 9 0 0 1-13.2 8L7 25l1.7-4.2A9 9 0 1 1 25 15.3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M12 13.5h8m-8 4h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <h3>Informasi melalui WhatsApp</h3>
                            <p>Integrasi notifikasi WhatsApp direncanakan untuk dikembangkan pada tahap berikutnya.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="section contact-section" id="kontak" aria-labelledby="contact-title">
                <div class="container contact-panel">
                    <div class="contact-copy">
                        <span class="eyebrow">KAMI SIAP MEMBANTU</span>
                        <h2 id="contact-title">Hubungi Syfa Rental Mobil</h2>
                        <p>Silakan kunjungi lokasi usaha kami untuk informasi lebih lanjut mengenai penyewaan.</p>
                    </div>
                    <div class="contact-details">
                        <span class="contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 32 32" fill="none">
                                <path d="M26 13c0 7-10 16-10 16S6 20 6 13a10 10 0 1 1 20 0Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <circle cx="16" cy="13" r="3" stroke="currentColor" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <div>
                            <span class="detail-label">Lokasi usaha</span>
                            <address>Beramban Raya, Kecamatan Pelaihari,<br>Kabupaten Tanah Laut</address>
                        </div>
                    </div>
                    <p class="contact-note">Nomor telepon dan WhatsApp resmi belum dicantumkan.</p>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="container footer-main">
                <div class="footer-about">
                    <a class="brand footer-brand" href="{{ route('home') }}" aria-label="SYFA CAR RENTAL - Beranda">
                        <span class="brand-mark" aria-hidden="true">
                            <svg viewBox="0 0 32 32" fill="none">
                                <path d="M5 19.5h22l-2.2-6.1a3 3 0 0 0-2.8-2H10a3 3 0 0 0-2.8 2L5 19.5Z" fill="currentColor" opacity=".18"/>
                                <path d="M5 19.5h22l-2.2-6.1a3 3 0 0 0-2.8-2H10a3 3 0 0 0-2.8 2L5 19.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M4.5 19.5v5h3m17 0h3v-5M8 24.5h16M8 19.5l1 2h14l1-2M10.5 15h11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="9" cy="21.5" r="1" fill="currentColor"/>
                                <circle cx="23" cy="21.5" r="1" fill="currentColor"/>
                            </svg>
                        </span>
                        <span class="brand-copy">
                            <span class="brand-name">SYFA</span>
                            <span class="brand-caption">CAR RENTAL</span>
                        </span>
                    </a>
                    <p>Syfa Rental Mobil membantu memenuhi kebutuhan perjalanan Anda dengan proses penyewaan yang mudah dan praktis.</p>
                </div>

                <div class="footer-links">
                    <h2>Navigasi</h2>
                    <a href="#beranda">Beranda</a>
                    <a href="#mobil">Mobil</a>
                    <a href="#cara-sewa">Cara Sewa</a>
                    <a href="#kontak">Kontak</a>
                </div>

                <div class="footer-location">
                    <h2>Lokasi</h2>
                    <p>Beramban Raya, Kecamatan Pelaihari,<br>Kabupaten Tanah Laut</p>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="container footer-bottom-inner">
                    <p>&copy; {{ now()->year }} SYFA CAR RENTAL. Hak cipta dilindungi.</p>
                    <a href="#beranda">Kembali ke atas <span aria-hidden="true">↑</span></a>
                </div>
            </div>
        </footer>
    </body>
</html>
