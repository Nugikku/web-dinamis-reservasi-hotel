<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        * { margin:0; padding:0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; min-height: 100vh; background: #f3f4f6; }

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
        
        .content { flex: 1; margin-left: 250px; padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-logout { background: #ef4444; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 0.9rem; }

        .table-container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th { text-align: left; background: #f8fafc; padding: 15px; color: #64748b; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: middle; }

        .btn-edit { background: #3b82f6; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 0.85rem; }
        .btn-delete { background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 0.85rem; margin-left: 5px; }
        
        .modal { display: none; position: fixed; z-index: 999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: white; margin: 5% auto; padding: 30px; border-radius: 10px; width: 40%; max-width: 500px; position: relative; }
        .close-btn { position: absolute; right: 20px; top: 15px; font-size: 24px; cursor: pointer; color: #aaa; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size:0.9rem;}
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-submit { background: #f97316; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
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
            <li><a href="<?= base_url('admin/laporan') ?>">Laporan / Pesan</a></li>
            <li><a href="<?= base_url('admin/users') ?>" class="active">Kelola Pengguna</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="page-header">
            <h1>Manajemen Pengguna</h1>
            <a href="<?= base_url('auth/logout') ?>" class="btn-logout">Logout</a>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div style="background:#dcfce7; color:#15803d; padding:15px; border-radius:8px; margin-bottom:20px;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div style="background:#fee2e2; color:#b91c1c; padding:15px; border-radius:8px; margin-bottom:20px;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td>#<?= $user['id_user'] ?></td>
                        <td><?= $user['nama_lengkap'] ?></td>
                        <td><strong>@<?= $user['username'] ?></strong></td>
                        <td><?= $user['email'] ?></td>
                        <td>
                            <span style="font-weight:bold; color: <?= ($user['role']=='admin') ? '#f97316' : '#64748b' ?>">
                                <?= strtoupper($user['role']) ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn-edit" 
                                onclick="openEditModal(
                                    '<?= $user['id_user'] ?>', 
                                    '<?= $user['nama_lengkap'] ?>', 
                                    '<?= $user['username'] ?>', 
                                    '<?= $user['email'] ?>', 
                                    '<?= $user['no_telepon'] ?>'
                                )">Edit</button>

                            <a href="<?= base_url('admin/users/delete/' . $user['id_user']) ?>" 
                            class="btn-delete"
                            onclick="return confirm('Yakin hapus? Data reservasi user ini juga akan hilang permanen.')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h3 style="margin-bottom:20px;">Edit Profil Pengguna</h3>

            <form action="<?= base_url('admin/users/update') ?>" method="POST">
                <input type="hidden" name="id_user" id="id_user">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" id="username" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="telepon" id="telepon" required>
                </div>

                <div class="form-group">
                    <label>Reset Password (Opsional)</label>
                    <input type="password" name="password" placeholder="Isi jika ingin mengganti password user">
                </div>

                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("editModal");
        
        const idInput = document.getElementById("id_user");
        const namaInput = document.getElementById("nama");
        const usernameInput = document.getElementById("username");
        const emailInput = document.getElementById("email");
        const telpInput = document.getElementById("telepon");

        // Fungsi Membuka Modal (Parameter Role Dihapus)
        function openEditModal(id, nama, username, email, telp) {
            modal.style.display = "block";
            idInput.value = id;
            namaInput.value = nama;
            usernameInput.value = username;
            emailInput.value = email;
            telpInput.value = telp;
        }

        function closeModal() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>