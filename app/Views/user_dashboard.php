<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    
    <style>
        body { background-color: #f3f4f6; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        
        /* Container Utama */
        .dashboard-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
            min-height: 60vh;
        }

        /* Tombol Kembali */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            margin-bottom: 20px;
            background: white;
            padding: 12px 25px;
            border-radius: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #eee;
        }
        
        .btn-back:hover {
            background: #f97316;
            color: white;
            transform: translateX(-5px);
            border-color: #f97316;
        }

        /* Header Profil */
        .profile-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 80px; height: 80px;
            background: #f97316;
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }

        .profile-info h2 { margin: 0; color: #333; }
        .profile-info p { margin: 5px 0 0; color: #666; }

        /* TAB NAVIGATION */
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #e5e7eb; }
        .tab-btn {
            padding: 10px 20px;
            background: none; border: none;
            font-size: 1rem; font-weight: 600; color: #666;
            cursor: pointer; position: relative;
            transition: 0.3s;
        }
        .tab-btn.active { color: #f97316; }
        .tab-btn.active::after {
            content: ''; position: absolute; bottom: -2px; left: 0;
            width: 100%; height: 3px; background: #f97316;
        }

        /* TAB CONTENT AREA */
        .tab-content { display: none; animation: fadeIn 0.5s; }
        .tab-content.active { display: block; }

        /* --- CARD BOOKING STYLE --- */
        .booking-card {
            background: white; border-radius: 12px;
            padding: 20px; margin-bottom: 20px;
            display: flex; gap: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            border: 1px solid #f0f0f0;
        }
        .bk-img { width: 120px; height: 80px; border-radius: 8px; object-fit: cover; }
        .bk-info { flex: 1; }
        .bk-title { font-weight: 700; color: #333; font-size: 1.1rem; margin-bottom: 5px; }
        .bk-date { font-size: 0.9rem; color: #666; margin-bottom: 10px; }
        .bk-price { font-weight: 700; color: #f97316; }
        
        /* Status Badge */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .bg-pending { background: #ffedd5; color: #c2410c; }
        .bg-sukses { background: #dcfce7; color: #15803d; }
        .bg-batal { background: #fee2e2; color: #991b1b; }

        .btn-invoice {
            display: inline-block; text-decoration: none;
            background: #333; color: white; padding: 8px 15px;
            border-radius: 6px; font-size: 0.85rem; margin-top: 10px;
            transition: 0.3s;
        }
        .btn-invoice:hover { background: #f97316; }

        /* --- MESSAGE STYLE --- */
        .msg-card {
            background: white; border-radius: 12px;
            padding: 20px; margin-bottom: 20px;
            border-left: 5px solid #ddd;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        }
        .msg-card.replied { border-left-color: #22c55e; } /* Hijau jika dibalas */
        
        .msg-header { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.85rem; color: #888; }
        .msg-body { background: #f9fafb; padding: 15px; border-radius: 8px; color: #333; margin-bottom: 10px; }
        
        .admin-reply {
            background: #f0fdf4; /* Hijau muda */
            padding: 15px; border-radius: 8px;
            border: 1px solid #bbf7d0;
            color: #166534;
            display: flex; gap: 10px;
        }

        /* Empty State */
        .empty-state { text-align: center; padding: 40px; color: #888; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 768px) {
            .booking-card { flex-direction: column; }
            .bk-img { width: 100%; height: 150px; }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <a href="<?= base_url('/') ?>" class="btn-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Beranda
        </a>

        <div class="profile-header">
            <div class="profile-avatar">
                <?= substr(session()->get('nama_lengkap'), 0, 1) ?>
            </div>
            <div class="profile-info">
                <h2>Halo, <?= session()->get('nama_lengkap') ?></h2>
                <p><?= session()->get('email') ?></p>
            </div>
        </div>

        <div class="tabs">
            <button class="tab-btn active" onclick="openTab('bookingTab', this)">Riwayat Booking</button>
            <button class="tab-btn" onclick="openTab('pesanTab', this)">Kotak Pesan</button>
        </div>

        <div id="bookingTab" class="tab-content active">
            
            <?php if(empty($booking)): ?>
                <div class="empty-state">
                    <p>Belum ada riwayat pemesanan kamar.</p>
                    <a href="<?= base_url('/#kamar') ?>" style="color:#f97316; text-decoration:none; font-weight:600;">Cari Kamar Sekarang</a>
                </div>
            <?php else: ?>
                <?php foreach($booking as $row): ?>
                <div class="booking-card">
                    <img src="<?= base_url('image/' . $row['gambar']) ?>" alt="Kamar" class="bk-img">
                    <div class="bk-info">
                        <div style="display:flex; justify-content:space-between; align-items:start;">
                            <div class="bk-title"><?= $row['nama_kamar'] ?> (<?= $row['jumlah_kamar'] ?> Kamar)</div>
                            
                            <?php 
                                $badgeClass = 'bg-pending';
                                if($row['status'] == 'Dikonfirmasi' || $row['status'] == 'Selesai') $badgeClass = 'bg-sukses';
                                if($row['status'] == 'Batal') $badgeClass = 'bg-batal';
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= $row['status'] ?></span>
                        </div>

                        <div class="bk-date">
                            <?= date('d M Y', strtotime($row['tgl_checkin'])) ?> — <?= date('d M Y', strtotime($row['tgl_checkout'])) ?>
                        </div>
                        
                        <div class="bk-price">Total: Rp <?= number_format($row['total_biaya'], 0, ',', '.') ?></div>

                        <a href="<?= base_url('kamar/pembayaran/' . $row['id_reservasi']) ?>" class="btn-invoice">Lihat Invoice & Bukti</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <div id="pesanTab" class="tab-content">
            
            <?php if(empty($messages)): ?>
                <div class="empty-state">
                    <p>Belum ada riwayat pesan / laporan.</p>
                    <a href="<?= base_url('kontak') ?>" style="color:#f97316; text-decoration:none; font-weight:600;">Kirim Pesan ke Admin</a>
                </div>
            <?php else: ?>
                <?php foreach($messages as $msg): ?>
                    <div class="msg-card <?= (!empty($msg['balasan'])) ? 'replied' : '' ?>">
                        <div class="msg-header">
                            <span>Dikirim tanggal: <?= date('d M Y, H:i', strtotime($msg['tgl_kirim'])) ?></span>
                            <span>Status: 
                                <strong><?= (!empty($msg['balasan'])) ? '<span style="color:#166534">Dibalas</span>' : 'Menunggu' ?></strong>
                            </span>
                        </div>
                        
                        <div class="msg-body">
                            <strong>Anda:</strong><br>
                            <?= $msg['isi_pesan'] ?>
                        </div>

                        <?php if(!empty($msg['balasan'])): ?>
                            <div class="admin-reply">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                <div>
                                    <strong>Admin:</strong><br>
                                    <?= $msg['balasan'] ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

    </div>

    <script>
        // Script Sederhana untuk Ganti Tab
        function openTab(tabName, btn) {
            // Sembunyikan semua tab content
            var contents = document.getElementsByClassName("tab-content");
            for (var i = 0; i < contents.length; i++) {
                contents[i].classList.remove("active");
            }
            // Hapus class active dari semua tombol
            var btns = document.getElementsByClassName("tab-btn");
            for (var i = 0; i < btns.length; i++) {
                btns[i].classList.remove("active");
            }
            // Tampilkan tab yang dipilih
            document.getElementById(tabName).classList.add("active");
            btn.classList.add("active");
        }
    </script>

</body>
</html>