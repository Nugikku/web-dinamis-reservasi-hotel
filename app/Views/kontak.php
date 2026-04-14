<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <link rel="stylesheet" href="<?= base_url('style/navbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/kontak.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/footer.css') ?>">
</head>
<body>

    <?= view('navbar') ?>

    <header class="kontak-header">
        <div class="header-content">
            <h1>Hubungi Kami</h1>
            <p>Butuh bantuan reservasi? Tim kami siap membantu. Isi formulir ini atau cek lokasi hotel pada peta di bawah.</p>
        </div>
    </header>

    <section class="contact-section">
        
        <div class="contact-wrapper">
            
            <div class="contact-info">
                <h3>Informasi Hotel</h3>
                
                <div class="info-list">
                    <div class="info-item">
                        <div class="icon-circle">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        </div>
                        <div class="info-text">
                            <h4>Alamat</h4>
                            <p>Jl. Bhayangkara No.55<br>Jawa Tengah, Indonesia</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon-circle">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </div>
                        <div class="info-text">
                            <h4>Telepon</h4>
                            <p>+62 21 5555 8888</p>
                            <p>+62 812 3456 7890 (WA)</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon-circle">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <div class="info-text">
                            <h4>Email</h4>
                            <p>reservasi@anugrahhotel.com</p>
                            <p>info@anugrahhotel.com</p>
                        </div>
                    </div>
                </div>

                <div class="social-icons">
                    <a href="#"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
                    <a href="#"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
                </div>
            </div>

            <div class="contact-form">
                <h3>Kirim Pesan</h3>
                <p>Masukan saran, kritik, atau pertanyaan Anda di sini.</p>

                <?php if(session()->getFlashdata('success')):?>
                    <div style="background:#dcfce7; color:#166534; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:500;">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif;?>
                
                <?php if(session()->getFlashdata('error')):?>
                    <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:10px; margin-bottom:20px;">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif;?>

                <form action="<?= base_url('kontak/kirim') ?>" method="POST">
                    
                    <div class="input-box">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="input-box">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="contoh@email.com" required>
                    </div>

                    <div class="input-box">
                        <label>Pesan</label>
                        <textarea name="pesan" placeholder="Tulis pesan Anda di sini..." rows="4" required></textarea>
                    </div>

                    <button type="submit" class="btn-kirim">
                        Kirim Pesan 
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                    </button>
                </form>
            </div>

        </div>
    </section>

    <section class="map-section">
        <div class="map-wrapper">
            <h3>Lokasi Kami</h3>
            <div class="map-frame">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3954.970775279832!2d110.80662507508478!3d-7.578159992436203!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a16783dbd32eb%3A0xe852ba0aa1842158!2sUniversitas%20Duta%20Bangsa%20(Kampus%201%20Bhayangkara)!5e0!3m2!1sid!2sid!4v1768319403328!5m2!1sid!2sid" 
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <?= view('footer') ?>

    <script src="<?= base_url('js/navbar.js') ?>"></script>

</body>
</html>