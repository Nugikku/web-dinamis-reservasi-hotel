<nav class="navbar">
    <div class="logo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 21h18M5 21V7l8-4 8 4v14M8 21v-4h8v4"/>
        </svg>
        <span>ANUGRAH HOTEL</span>
    </div>
    
    <ul class="nav-links">
        <li><a href="<?= base_url('/') ?>">Beranda</a></li>    
        <li><a href="<?= base_url('fasilitas') ?>">Fasilitas</a></li> 
        <li><a href="<?= base_url('kontak') ?>">Kontak</a></li>
    </ul>

    <div class="auth-buttons">
        <?php if(session()->get('isLoggedIn')): ?>
            <a href="<?= base_url('dashboard/user') ?>" class="btn-masuk" style="background:rgba(255,255,255,0.2);">
                <?= session()->get('username'); ?>
            </a>
            
            <a href="<?= base_url('auth/logout') ?>" class="btn-daftar" style="background:#dc2626; border-color:#dc2626;">Keluar</a>
        <?php else: ?>
            <a href="<?= base_url('login') ?>" class="btn-masuk">Masuk</a>
            <a href="<?= base_url('register') ?>" class="btn-daftar">Daftar</a>
        <?php endif; ?>
    </div>
</nav>