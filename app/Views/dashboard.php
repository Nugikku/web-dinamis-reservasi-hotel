<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <link rel="stylesheet" href="<?= base_url('style/navbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/footer.css') ?>">
</head>
<body>

    <?= view('navbar') ?>

    <header class="hero">
        <div class="hero-content">
            <h1>Staycation Impian <br> <span class="text-orange">Mulai Di Sini</span></h1>
            <p>Nikmati kemewahan dan kenyamanan istirahat Anda dengan harga terbaik di lokasi strategis.</p>
            
            <a href="#kamar" class="btn-primary">Lihat Kamar Tersedia</a>
        </div>
    </header>

    <section id="kamar" class="kamar-section">
        <div class="kamar-header">
            <div class="kamar-header-content">
                <h2>Pilih Kenyamanan Anda</h2>
                <p>Temukan kamar terbaik yang sesuai dengan kebutuhan liburan atau bisnis Anda.</p>
            </div>
        </div>

        <div class="main-container">
            <div class="info-bar">Kamar Tersedia Yang Kami Tawarkan</div>

            <div class="room-grid">
                <?php foreach($kamar as $k): ?>
                <div class="room-card">
                    <div class="room-img-box">
                        <img src="<?= base_url('image/' . $k['gambar']) ?>" alt="<?= $k['nama_kamar'] ?>" class="room-img">
                        <div class="price-tag-float">Rp <?= number_format($k['harga_per_malam'], 0, ',', '.') ?> / Malam</div>
                    </div>
                    
                    <div class="room-content">
                        <span class="room-category text-orange"><?= strtoupper($k['tipe_kamar']) ?></span>
                        <h3><?= $k['nama_kamar'] ?></h3>
                        
                        <div class="facilities" style="margin-bottom:15px; min-height:40px;">
                            <p style="font-size:0.85rem; color:#666;">
                                <?= substr($k['deskripsi'], 0, 80) ?>...
                            </p>
                        </div>

                        <div class="room-footer">
                            <div class="price-info">
                                <span class="price-main">Rp <?= number_format($k['harga_per_malam']/1, 0) ?></span>
                                <span class="price-per">/ malam</span>
                            </div>
                            <a href="<?= base_url('kamar/detail/' . $k['id_kamar']) ?>" class="btn-detail">Detail</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div> 
        </div> 
    </section>

    <section class="about-section">
        <div class="main-container about-wrapper">
            <div class="about-images">
                <div class="img-row-top">
                    <img src="<?= base_url('image/recep.jpg') ?>" class="img-small">
                    <img src="<?= base_url('image/lux.jpg') ?>" class="img-small">
                </div>
                <div class="img-row-bottom">
                    <img src="<?= base_url('image/pemandangan.jpg') ?>" class="img-large">
                </div>
            </div>
            <div class="about-text">
                <span class="sub-title">TENTANG KAMI</span>
                <h2>Nikmati Pengalaman Menginap yang Tak Terlupakan</h2>
                <p class="desc">
                    Anugrah Hotel hadir untuk memberikan pengalaman istirahat terbaik bagi Anda dan keluarga. Terletak di jantung kota dengan pemandangan menakjubkan, kami menawarkan kamar dengan kemewahan modern dan tentu dengan fasilitas terbaik untuk anda.
                </p>
                <a href="<?= base_url('kontak') ?>" class="btn-about">Hubungi Kami!</a>
            </div>
        </div>
    </section>

    <?= view('footer') ?>

    <script src="<?= base_url('js/navbar.js') ?>"></script>
    <script src="<?= base_url('js/dashboard.js') ?>"></script>

</body>
</html>