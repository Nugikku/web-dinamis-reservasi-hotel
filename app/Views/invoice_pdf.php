<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice PDF</title>
    <link rel="stylesheet" href="<?= base_url('style/invoice_pdf.css') ?>">
</head>
<body>

    <div class="header">
        <h1>ANUGRAH HOTEL</h1>
        <p>Jl. Bhayangkara No.55, Jawa Tengah, Indonesia</p>
        <p>Email: info@anugrahhotel.com | Telp: +62 21 5555 8888</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="60%">
                <strong>DITAGIHKAN KEPADA:</strong><br>
                <?= $trx['nama_lengkap'] ?><br>
                User ID: #<?= $trx['id_user'] ?>
            </td>
            <td width="40%" style="text-align:right;">
                <strong>INVOICE #RES-<?= str_pad($trx['id_reservasi'], 5, '0', STR_PAD_LEFT) ?></strong><br>
                Tanggal: <?= date('d F Y') ?><br>
                Status: <?= $trx['status'] ?>
            </td>
        </tr>
    </table>

    <table class="inv-table">
        <thead>
            <tr>
                <th>Deskripsi Item</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Jml</th>
                <th style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <?= $trx['nama_kamar'] ?> (<?= $trx['tipe_kamar'] ?>)
                    <?php if($trx['sarapan'] == 1) echo "<br><small>+ Termasuk Sarapan</small>"; ?>
                </td>
                <td><?= date('d/m/Y', strtotime($trx['tgl_checkin'])) ?></td>
                <td><?= date('d/m/Y', strtotime($trx['tgl_checkout'])) ?></td>
                <td><?= $trx['jumlah_kamar'] ?></td>
                <td style="text-align:right;">
                    Rp <?= number_format($trx['total_biaya'], 0, ',', '.') ?>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="text-align:right; font-weight:bold;">TOTAL TAGIHAN</td>
                <td class="total" style="text-align:right;">Rp <?= number_format($trx['total_biaya'], 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <div class="payment-info">
        <strong>Instruksi Pembayaran:</strong><br>
        Silakan transfer total tagihan ke salah satu rekening berikut:<br>
        <ul>
            <li>BCA: 123 456 7890 (Anugrah Hotel)</li>
            <li>Mandiri: 987 654 3210 (Anugrah Hotel)</li>
        </ul>
        <small>*Simpan bukti transfer Anda untuk konfirmasi.</small>
    </div>

    <div style="margin-top: 50px; text-align: center; color: #888; font-size: 10px;">
        Dokumen ini dibuat secara otomatis oleh komputer dan sah tanpa tanda tangan.
    </div>

</body>
</html>