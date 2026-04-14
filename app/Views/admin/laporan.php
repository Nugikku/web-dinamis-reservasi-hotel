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

        /* TABLE */
        .table-container {
            background: white; padding: 25px; border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th { text-align: left; background: #f8fafc; padding: 15px; color: #64748b; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: top; }

        /* Badges */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .bg-Menunggu { background: #ffedd5; color: #c2410c; }
        .bg-Dibalas { background: #dcfce7; color: #15803d; }

        /* Button Reply */
        .btn-reply {
            background: #0f172a; color: white; border: none; padding: 8px 15px;
            border-radius: 5px; cursor: pointer; font-size: 0.85rem; text-decoration: none;
        }
        .btn-reply:hover { background: #f97316; }
        
        .balasan-box {
            background: #f0fdf4; padding: 10px; border-radius: 5px; 
            margin-top: 5px; font-size: 0.85rem; color: #166534; border: 1px solid #bbf7d0;
        }

        /* --- MODAL (POPUP) STYLE --- */
        .modal {
            display: none; position: fixed; z-index: 999; left: 0; top: 0;
            width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white; margin: 10% auto; padding: 30px;
            border-radius: 10px; width: 50%; max-width: 500px; position: relative;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .close-btn {
            position: absolute; right: 20px; top: 15px; font-size: 24px; cursor: pointer; color: #aaa;
        }
        .close-btn:hover { color: #000; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group textarea {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;
            font-family: sans-serif; resize: vertical; min-height: 100px;
        }
        .btn-submit {
            background: #f97316; color: white; border: none; padding: 10px 20px;
            border-radius: 5px; cursor: pointer; font-weight: 600; width: 100%;
        }
        .btn-submit:hover { background: #ea580c; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>ADMIN PANEL</h2>
        </div>
        <ul class="menu">
            <li><a href="<?= base_url('admin') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/reservasi') ?>">Kelola Booking</a></li>
            <li><a href="<?= base_url('admin/laporan') ?>" class="active">Laporan / Pesan</a></li>
            <li><a href="<?= base_url('admin/users') ?>">Kelola Pengguna</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="page-header">
            <h1>Laporan & Pesan Masuk</h1>
            <a href="<?= base_url('auth/logout') ?>" class="btn-logout">Logout</a>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div style="background:#dcfce7; color:#15803d; padding:15px; border-radius:8px; margin-bottom:20px;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="20%">Pengirim</th>
                        <th width="40%">Isi Pesan</th>
                        <th width="15%">Waktu</th>
                        <th width="10%">Status</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pesan as $row): ?>
                    <tr>
                        <td>#<?= $row['id_pesan'] ?></td>
                        <td>
                            <strong><?= $row['nama_pengirim'] ?></strong><br>
                            <small style="color:#888;"><?= $row['email_pengirim'] ?></small>
                        </td>
                        <td>
                            <?= $row['isi_pesan'] ?>
                            
                            <?php if($row['status_pesan'] == 'Dibalas'): ?>
                                <div class="balasan-box">
                                    <strong>Admin:</strong> <?= $row['balasan'] ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y H:i', strtotime($row['tgl_kirim'])) ?></td>
                        <td>
                            <span class="badge bg-<?= $row['status_pesan'] ?>">
                                <?= $row['status_pesan'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['status_pesan'] == 'Menunggu'): ?>
                                <button class="btn-reply" onclick="openModal(<?= $row['id_pesan'] ?>, '<?= $row['nama_pengirim'] ?>')">
                                    Balas
                                </button>
                            <?php else: ?>
                                <span style="color:#aaa; font-size:0.8rem;">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if(empty($pesan)): ?>
                <div style="padding:40px; text-align:center; color:#888;">Belum ada pesan masuk.</div>
            <?php endif; ?>
        </div>
    </div>

    <div id="replyModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h3 style="margin-bottom:20px;">Balas Pesan</h3>
            
            <p style="margin-bottom:15px;">Kepada: <strong id="namaPenerima"></strong></p>

            <form action="<?= base_url('admin/laporan/balas') ?>" method="POST">
                <input type="hidden" name="id_pesan" id="idPesanInput">
                
                <div class="form-group">
                    <label>Isi Balasan:</label>
                    <textarea name="balasan" required placeholder="Tulis balasan Anda di sini..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Kirim Balasan</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("replyModal");
        const idPesanInput = document.getElementById("idPesanInput");
        const namaPenerima = document.getElementById("namaPenerima");

        function openModal(id, nama) {
            modal.style.display = "block";
            idPesanInput.value = id;
            namaPenerima.innerText = nama;
        }

        function closeModal() {
            modal.style.display = "none";
        }

        // Tutup modal jika klik di luar area putih
        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>