<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        * { margin:0; padding:0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; min-height: 100vh; background: #f3f4f6; }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #1e293b;
            color: white;
            display: flex; flex-direction: column;
            position: fixed; height: 100%;
        }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid #334155; }
        .sidebar-header h2 { font-size: 1.2rem; color: #f97316; }
        
        .menu { list-style: none; margin-top: 20px; }
        .menu a {
            display: block; padding: 15px 25px;
            color: #cbd5e1; text-decoration: none;
            transition: 0.3s; display: flex; align-items: center; gap: 10px;
        }
        .menu a:hover, .menu a.active { background: #334155; color: white; border-left: 4px solid #f97316; }
        
        /* CONTENT */
        .content { flex: 1; margin-left: 250px; padding: 30px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-logout { background: #ef4444; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 0.9rem; }

        /* WIDGETS */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card h3 { font-size: 2rem; color: #333; margin-bottom: 5px; }
        .card p { color: #666; font-size: 0.9rem; }
        .icon-stat { float: right; font-size: 1.5rem; opacity: 0.2; }

        /* TABLE */
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .table-container h3 { margin-bottom: 20px; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #f8fafc; padding: 12px; color: #64748b; font-size: 0.85rem; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .bg-pending { background: #ffedd5; color: #c2410c; }
        .bg-sukses { background: #dcfce7; color: #15803d; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>ADMIN PANEL</h2>
        </div>
        <ul class="menu">
            <li><a href="<?= base_url('admin') ?>" class="active">Dashboard</a></li>
            <li><a href="<?= base_url('admin/reservasi') ?>">Kelola Booking</a></li>
            <li><a href="<?= base_url('admin/laporan') ?>">Laporan / Pesan</a></li>
            <li><a href="<?= base_url('admin/users') ?>">Kelola Pengguna</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="top-bar">
            <h1>Dashboard Overview</h1>
            <a href="<?= base_url('auth/logout') ?>" class="btn-logout">Logout</a>
        </div>

        <div class="stats-grid">
            <div class="card" style="border-bottom: 4px solid #f97316;">
                <div class="icon-stat">⏳</div>
                <h3><?= $jml_pending ?></h3>
                <p>Booking Pending</p>
            </div>
            <div class="card" style="border-bottom: 4px solid #3b82f6;">
                <div class="icon-stat">📅</div>
                <h3><?= $jml_booking ?></h3>
                <p>Total Booking</p>
            </div>
            <div class="card" style="border-bottom: 4px solid #22c55e;">
                <div class="icon-stat">📩</div>
                <h3><?= $jml_pesan ?></h3>
                <p>Pesan Masuk</p>
            </div>
            <div class="card" style="border-bottom: 4px solid #a855f7;">
                <div class="icon-stat">👥</div>
                <h3><?= $jml_user ?></h3>
                <p>Total Tamu</p>
            </div>
        </div>

        <div class="table-container">
            <h3>5 Pemesanan Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Tamu</th>
                        <th>Kamar</th>
                        <th>Check-in</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($booking_terbaru as $row): ?>
                    <tr>
                        <td>#<?= $row['id_reservasi'] ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><?= $row['nama_kamar'] ?></td>
                        <td><?= $row['tgl_checkin'] ?></td>
                        <td>Rp <?= number_format($row['total_biaya'],0,',','.') ?></td>
                        <td>
                            <span class="badge <?= ($row['status']=='Pending')?'bg-pending':'bg-sukses' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>