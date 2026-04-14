<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Anugrah Hotel</title>
    
    <link rel="stylesheet" href="<?= base_url('style/daftar.css'); ?>">
</head>
<body>

    <div class="register-container">
        
        <div class="left-section">
            <div class="overlay"></div>
            
            <div class="brand-logo">ANUGRAH HOTEL</div>

            <div class="hero-text">
                <h1>Liburan Impian Dimulai Di Sini.</h1>
                <p>Bergabunglah dengan keanggotaan eksklusif kami dan nikmati penawaran terbaik untuk pengalaman menginap tak terlupakan.</p>
            </div>
        </div>

        <div class="right-section">
            
            <div class="top-link">
                Sudah punya akun? <a href="<?= base_url('login'); ?>">Masuk</a>
            </div>

            <div class="form-wrapper">
                <h2>Buat Akun Tamu</h2>
                <p class="subtitle">Silakan isi data diri Anda untuk kemudahan reservasi.</p>

                <?php if(session()->getFlashdata('errors')): ?>
                    <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                        <?php foreach(session()->getFlashdata('errors') as $error): ?>
                            <p style="margin:0;">• <?= $error ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/prosesRegister'); ?>" method="POST">
                    
                    <div class="form-row">
                        <div class="input-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="fullname" placeholder="Contoh: Nugroho Saputra" value="<?= old('fullname'); ?>" required>
                        </div>
                        <div class="input-group">
                            <label>Username</label>
                            <input type="text" name="username" placeholder="Nugroho123" value="<?= old('username'); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label>Alamat Email</label>
                            <input type="email" name="email" placeholder="nama@email.com" value="<?= old('email'); ?>" required>
                        </div>
                        <div class="input-group">
                            <label>No. Telepon</label>
                            <input type="tel" name="phone" placeholder="0812..." value="<?= old('phone'); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label>Kata Sandi</label>
                            <input type="password" name="password" placeholder="Min. 8 karakter" required>
                        </div>
                        <div class="input-group">
                            <label>Ulangi Sandi</label>
                            <input type="password" name="confirm_password" placeholder="Ulangi sandi" required>
                        </div>
                    </div>

                    <div class="terms-check">
                        <label>
                            <input type="checkbox" required>
                            <span>Saya menyetujui <a href="#">Syarat & Ketentuan</a> Hotel.</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-daftar">Daftar Sekarang</button>
                </form>
            </div>
        </div>

    </div>

</body>
</html>