<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <link rel="stylesheet" href="<?= base_url('style/navbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/fasilitas.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/footer.css') ?>">
</head>
<body>

    <?= view('navbar') ?>

    <header class="fasilitas-header">
        <div class="header-content">
            <h1>Fasilitas Kami</h1>
            <p>Kami menyediakan berbagai fasilitas premium untuk menunjang kenyamanan dan kebutuhan gaya hidup Anda selama menginap.</p>
        </div>
    </header>

    <section class="fasilitas-section">
        <div class="grid-container">
            
            <div class="facility-card">
                <div class="card-image-box">
                    <img src="<?= base_url('image/kolam.jpg') ?>" alt="Infinity Pool">
                    <div class="icon-overlay">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12h20"></path><path d="M2 16h20"></path><path d="M2 8h20"></path><path d="M12 2v20"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Infinity Pool</h3>
                    <p>Nikmati sensasi berenang dengan pemandangan kota dari ketinggian. Kolam renang kami dirancang untuk relaksasi maksimal.</p>
                    <div class="hours-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span>06:00 - 20:00</span>
                    </div>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-image-box">
                    <img src="<?= base_url('image/resto.jpg') ?>" alt="Lounge & Resto">
                    <div class="icon-overlay">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Lounge & Resto</h3>
                    <p>Sajikan lidah Anda dengan hidangan lokal dan internasional yang disiapkan oleh chef profesional kami.</p>
                    <div class="hours-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span>24 Jam</span>
                    </div>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-image-box">
                    <img src="<?= base_url('image/gym.jpg') ?>" alt="Fitness Center">
                    <div class="icon-overlay">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6.5 6.5l11 11"></path><path d="M21 21l-1-1"></path><path d="M3 3l1 1"></path><path d="M18 22l4-4"></path><path d="M2 6l4-4"></path><path d="M3 10l7-7"></path><path d="M14 21l7-7"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Fitness Center</h3>
                    <p>Tetap bugar selama liburan dengan peralatan gym modern dan lengkap. Tersedia pelatih pribadi by request.</p>
                    <div class="hours-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span>06:00 - 22:00</span>
                    </div>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-image-box">
                    <img src="<?= base_url('image/spa.jpg') ?>" alt="Royal Spa">
                    <div class="icon-overlay">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Royal Spa & Massage</h3>
                    <p>Manjakan diri Anda dengan perawatan spa tradisional dan modern untuk mengembalikan kesegaran tubuh.</p>
                    <div class="hours-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span>09:00 - 21:00</span>
                    </div>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-image-box">
                    <img src="<?= base_url('image/meeting.jpg') ?>" alt="Business Center">
                    <div class="icon-overlay">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Business Center</h3>
                    <p>Ruang pertemuan eksklusif dengan peralatan audio visual lengkap untuk kebutuhan bisnis Anda.</p>
                    <div class="hours-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span>Reservasi</span>
                    </div>
                </div>
            </div>

            <div class="facility-card">
                <div class="card-image-box">
                    <img src="<?= base_url('image/wifi.jpg') ?>" alt="High Speed Wifi">
                    <div class="icon-overlay">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12.55a11 11 0 0 1 14.08 0"></path>
                            <path d="M1.42 9a16 16 0 0 1 21.16 0"></path>
                            <path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path>
                            <line x1="12" y1="20" x2="12.01" y2="20"></line>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <h3>High-Speed WiFi</h3>
                    <p>Koneksi internet super cepat hingga 100Mbps di seluruh area hotel, gratis untuk semua tamu menginap.</p>
                    <div class="hours-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span>24 Jam</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <?= view('footer') ?>

    <script src="<?= base_url('js/navbar.js') ?>"></script>

</body>
</html>