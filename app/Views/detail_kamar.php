<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="<?= base_url('style/navbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/detail_kamar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('style/footer.css') ?>">
</head>
<body>

    <?= view('navbar') ?>

    <header class="fasilitas-header"></header>

    <section class="detail-section">
        <div class="detail-container">
            
            <div class="room-content">
                <div class="image-frame">
                    <img src="<?= base_url('image/' . $kamar['gambar']) ?>" alt="<?= $kamar['nama_kamar'] ?>" class="main-img">
                </div>
                
                <div class="info-text">
                    <h1 class="room-title"><?= $kamar['nama_kamar'] ?></h1>

                    <hr class="divider">

                    <h3>Deskripsi Kamar</h3>
                    <p class="desc">    
                        <?= $kamar['deskripsi'] ?>
                    </p>
                    
                    <h3>Aturan Menginap</h3>
                    <ul class="rules-list">
                        <li>Waktu Check-in: 14:00 WIB</li>
                        <li>Waktu Check-out: 12:00 WIB</li>
                        <li>Dilarang merokok di dalam kamar</li>
                        <li>Hewan peliharaan tidak diperbolehkan</li>
                    </ul>
                </div>
            </div>

            <div class="booking-sidebar">
                <div class="booking-card">
                    <h3>Booking Kamar</h3>
                    
                    <?php if(session()->getFlashdata('error')):?>
                        <div style="background:#fee2e2; color:#b91c1c; padding:10px; border-radius:8px; margin-bottom:15px; font-size:0.9rem;">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif;?>

                    <div class="price-tag">
                        Rp <span id="hargaPerMalam" data-harga="<?= $kamar['harga_per_malam'] ?>"><?= number_format($kamar['harga_per_malam'], 0, ',', '.') ?></span>
                        <span class="unit">/ malam</span>
                    </div>

                    <form action="<?= base_url('kamar/prosesBooking') ?>" method="POST">
                        
                        <input type="hidden" name="id_kamar" value="<?= $kamar['id_kamar'] ?>">

                        <div class="form-group">
                            <label>Tanggal Check-In</label>
                            <input type="date" name="checkin" id="checkin" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Check-Out</label>
                            <input type="date" name="checkout" id="checkout" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Kamar</label>
                            <input type="number" name="jml_kamar" id="jml_kamar" class="form-input" value="1" min="1" max="<?= $kamar['stok'] ?>">
                        </div>

                        <div class="form-group">
                            <label style="display:flex; align-items:center; cursor:pointer;">
                                <input type="checkbox" name="sarapan" id="sarapan" value="1">
                                <span style="margin-left:8px;">Tambah Sarapan <span style="color:#f97316;">(+Rp 100rb)</span></span>
                            </label>
                        </div>

                        <div class="cost-summary">
                            <div class="summary-row">
                                <span>Durasi</span>
                                <span id="durasiTxt">0 Malam</span>
                            </div>
                            <div class="summary-row">
                                <span>Sarapan</span>
                                <span id="sarapanTxt">Rp 0</span>
                            </div>
                            <div class="summary-row total">
                                <span>Estimasi Total</span>
                                <span id="totalTxt">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" class="btn-booking-now">
                            Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </section>

    <?= view('footer') ?>

    <script src="<?= base_url('js/navbar.js') ?>"></script>
    <script src="<?= base_url('js/detail_kamar.js') ?>"></script>

</body>
</html>