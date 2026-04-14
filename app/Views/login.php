<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Anugrah Hotel</title>
    
    <link rel="stylesheet" href="<?= base_url('style/login.css'); ?>">
</head>
<body>

    <div class="login-container">
        
        <div class="left-section">
            <div class="overlay"></div>
            
            <div class="brand-logo">
                ANUGRAH HOTEL
            </div>

            <div class="welcome-text">
                <h1>Selamat Datang Kembali.</h1>
                <p>Masuk untuk mengelola reservasi Anda dan merencanakan liburan berikutnya dengan pengalaman terbaik.</p>
            </div>
        </div>

        <div class="right-section">
            
            <div class="top-link">
                Belum punya akun? <a href="<?= base_url('register'); ?>">Daftar</a>
            </div>

            <div class="form-wrapper">
                <h2>Masuk Akun</h2>
                <p class="subtitle">Masukkan detail akun Anda untuk melanjutkan.</p>

                <?php if(session()->getFlashdata('error')):?>
                    <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif;?>
                
                <?php if(session()->getFlashdata('success')):?>
                    <div style="background: #dcfce7; color: #15803d; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif;?>

                <form action="<?= base_url('auth/prosesLogin'); ?>" method="POST">
                    
                    <div class="input-group">
                        <label>Alamat Email</label>
                        <input type="email" name="email" placeholder="nama@email.com" required>
                    </div>

                    <div class="input-group">
                        <label>Kata Sandi</label>
                        <input type="password" name="password" placeholder="Masukkan kata sandi" required>
                    </div>

                    <div class="actions">
                        <label class="remember-me">
                            <input type="checkbox" name="remember">
                            <span>Ingat Saya</span>
                        </label>
                        <a href="#" class="forgot-pass">Lupa Kata Sandi?</a>
                    </div>

                    <button type="submit" class="btn-login">Masuk Sekarang</button>
                </form>
            </div>
        </div>

    </div>

</body>
</html>