<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="<?= base_url('style/pembayaran.css') ?>">
</head>
<body>

    <div class="invoice-container">
        
        <div class="inv-header">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:15px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <h1>Pemesanan Berhasil!</h1>
            <p>ID Reservasi: #RES-<?= str_pad($trx['id_reservasi'], 5, '0', STR_PAD_LEFT) ?></p>
        </div>

        <div class="inv-details">
            <div class="box-info">
                <h4>Data Pemesan</h4>
                <p><?= $trx['nama_lengkap'] ?></p>
                <p style="font-weight:400; font-size:0.9rem;"><?= $trx['email'] ?></p>
            </div>
            <div class="box-info" style="text-align:right;">
                <h4>Status Pembayaran</h4>
                <span style="background:#ffedd5; color:#c2410c; padding:5px 15px; border-radius:20px; font-size:0.9rem; font-weight:700;">
                    <?= $trx['status'] ?>
                </span>
            </div>
        </div>

        <table class="inv-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th style="text-align:right;">Biaya</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong><?= $trx['nama_kamar'] ?></strong> (<?= $trx['tipe_kamar'] ?>)<br>
                        <span style="font-size:0.85rem; color:#888;">
                            Check-in: <?= date('d M Y', strtotime($trx['tgl_checkin'])) ?> <br>
                            Check-out: <?= date('d M Y', strtotime($trx['tgl_checkout'])) ?> <br>
                            (<?= $trx['jumlah_kamar'] ?> Kamar)
                        </span>
                    </td>
                    <td style="text-align:right;">
                        <?php 
                            // Hitung balik biaya kamar
                            // Total - Biaya Sarapan
                            $biayaTotal = $trx['total_biaya'];
                            // Ini hanya tampilan sederhana
                            echo "Rp " . number_format($biayaTotal, 0, ',', '.');
                        ?>
                    </td>
                </tr>
                <?php if($trx['sarapan'] == 1): ?>
                <tr>
                    <td><span style="color:#f97316;">+ Paket Sarapan</span></td>
                    <td style="text-align:right; font-size:0.9rem;">Termasuk</td>
                </tr>
                <?php endif; ?>
                <tr class="total-row">
                    <td>TOTAL PEMBAYARAN</td>
                    <td style="text-align:right;">Rp <?= number_format($trx['total_biaya'], 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="bank-section">
            <h4 style="margin-top:0;">Silakan Transfer ke Salah Satu Rekening:</h4>
            <div class="bank-list">
                <div class="bank-card">
                    <strong>BANK BCA</strong>
                    <span class="rek-num">123 456 7890</span>
                    <span style="font-size:0.8rem;">a.n Anugrah Hotel</span>
                </div>
                <div class="bank-card">
                    <strong>BANK MANDIRI</strong>
                    <span class="rek-num">987 654 3210</span>
                    <span style="font-size:0.8rem;">a.n Anugrah Hotel</span>
                </div>
            </div>
            <p style="margin-top:15px; font-size:0.9rem; color:#666; text-align:center;">
                *Silakan konfirmasi ke WhatsApp admin setelah melakukan transfer.
            </p>
        </div>

        <div class="actions">
            <a href="<?= base_url('kamar/cetakpdf/' . $trx['id_reservasi']) ?>" class="btn-pdf">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Unduh Nota PDF
            </a>
            <a href="<?= base_url('/') ?>" class="btn-home">Kembali ke Beranda</a>
        </div>

    </div>

</body>
</html>