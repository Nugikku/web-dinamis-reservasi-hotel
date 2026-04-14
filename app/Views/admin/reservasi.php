<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        * { margin:0; padding:0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; min-height: 100vh; background: #f3f4f6; }

        /* SIDEBAR (Sama seperti dashboard) */
        .sidebar {
            width: 250px; background: #1e293b; color: white;
            display: flex; flex-direction: column; position: fixed; height: 100%;
        }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid #334155; }
        .sidebar-header h2 { font-size: 1.2rem; color: #f97316; }
        .menu { list-style: none; margin-top: 20px; }
        .menu a {
            display: block; padding: 15px 25px; color: #cbd5e1; text-decoration: none;
            transition: 0.3s; display: flex; align-items: center; gap: 10px;
        }
        .menu a:hover, .menu a.active { background: #334155; color: white; border-left: 4px solid #f97316; }
        
        /* CONTENT */
        .content { flex: 1; margin-left: 250px; padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-logout { background: #ef4444; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 0.9rem; }
        
        /* TABLE STYLE */
        .table-container {
            background: white; padding: 25px; border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { text-align: left; background: #f8fafc; padding: 15px; color: #64748b; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; vertical-align: middle; }
        
        /* Badges Status */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .bg-Pending { background: #ffedd5; color: #c2410c; }
        .bg-Dikonfirmasi { background: #dcfce7; color: #15803d; }
        .bg-Selesai { background: #dbeafe; color: #1e40af; }
        .bg-Batal { background: #fee2e2; color: #991b1b; }

        /* Action Form */
        .action-form { display: flex; gap: 5px; }
        .select-status {
            padding: 6px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 0.9rem;
        }
        .btn-update {
            background: #0f172a; color: white; border: none; padding: 6px 12px;
            border-radius: 5px; cursor: pointer; font-size: 0.85rem;
        }
        .btn-update:hover { background: #f97316; }

        /* Alert */
        .alert-success {
            background: #dcfce7; color: #15803d; padding: 15px; border-radius: 8px; margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>ADMIN PANEL</h2>
        </div>
        <ul class="menu">
            <li><a href="<?= base_url('admin') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/reservasi') ?>" class="active">Kelola Booking</a></li>
            <li><a href="<?= base_url('admin/laporan') ?>">Laporan / Pesan</a></li>
            <li><a href="<?= base_url('admin/users') ?>">Kelola Pengguna</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="page-header">
            <h1>Daftar Reservasi Masuk</h1>
            <a href="<?= base_url('auth/logout') ?>" class="btn-logout">Logout</a>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tamu</th>
                        <th>Kamar & Info</th>
                        <th>Check-in/Out</th>
                        <th>Total</th>
                        <th>Status Saat Ini</th>
                        <th width="200">Aksi (Ubah Status)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($booking as $row): ?>
                    <tr>
                        <td><strong>#<?= $row['id_reservasi'] ?></strong></td>
                        <td>
                            <?= $row['nama_lengkap'] ?><br>
                            <small style="color:#888;">ID User: <?= $row['id_user'] ?></small>
                        </td>
                        <td>
                            <strong><?= $row['nama_kamar'] ?></strong><br>
                            <small>Jml: <?= $row['jumlah_kamar'] ?> | Sarapan: <?= $row['sarapan'] ? 'Ya' : 'Tidak' ?></small>
                        </td>
                        <td>
                            In: <?= date('d/m/y', strtotime($row['tgl_checkin'])) ?><br>
                            Out: <?= date('d/m/y', strtotime($row['tgl_checkout'])) ?>
                        </td>
                        <td style="font-weight:bold; color:#f97316;">
                            Rp <?= number_format($row['total_biaya'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $row['status'] ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td>
                            <form action="<?= base_url('admin/reservasi/update/' . $row['id_reservasi']) ?>" method="POST" class="action-form">
                                <select name="status" class="select-status">
                                    <option value="Pending" <?= ($row['status']=='Pending') ? 'selected' : '' ?>>Pending</option>
                                    <option value="Dikonfirmasi" <?= ($row['status']=='Dikonfirmasi') ? 'selected' : '' ?>>Konfirmasi</option>
                                    <option value="Selesai" <?= ($row['status']=='Selesai') ? 'selected' : '' ?>>Selesai</option>
                                    <option value="Batal" <?= ($row['status']=='Batal') ? 'selected' : '' ?>>Batal</option>
                                </select>
                                <button type="submit" class="btn-update">OK</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if(empty($booking)): ?>
                <div style="padding: 40px; text-align: center; color: #888;">
                    Belum ada data reservasi.
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>