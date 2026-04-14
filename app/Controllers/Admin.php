<?php

namespace App\Controllers;

use App\Models\ReservasiModel;
use App\Models\PesanModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    public function index()
    {
        $reservasiModel = new ReservasiModel();
        $pesanModel = new PesanModel();
        $userModel = new UserModel();

        // Menghitung Data untuk Widget Dashboard
        $data = [
            'title' => 'Admin Dashboard - Anugrah Hotel',
            
            // Hitung total booking status 'Pending'
            'jml_pending' => $reservasiModel->where('status', 'Pending')->countAllResults(),
            
            // Hitung total semua booking
            'jml_booking' => $reservasiModel->countAllResults(),
            
            // Hitung total pesan masuk
            'jml_pesan'   => $pesanModel->countAllResults(),
            
            // Hitung total User
            'jml_user'    => $userModel->where('role', 'tamu')->countAllResults(),

            // Ambil 5 Booking Terbaru (Untuk tabel mini)
            'booking_terbaru' => $reservasiModel->select('reservasi.*, users.nama_lengkap, kamar.nama_kamar')
                                                ->join('users', 'users.id_user = reservasi.id_user')
                                                ->join('kamar', 'kamar.id_kamar = reservasi.id_kamar')
                                                ->orderBy('tgl_pemesanan', 'DESC')
                                                ->limit(5)
                                                ->findAll()
        ];

        return view('admin/dashboard', $data);
    }

    // ==========================================================
    // 1. HALAMAN DAFTAR BOOKING
    // ==========================================================
    public function reservasi()
    {
        $reservasiModel = new ReservasiModel();

        // Ambil semua data reservasi, Join dengan User dan Kamar
        // Urutkan dari yang terbaru (DESC)
        $dataBooking = $reservasiModel->select('reservasi.*, users.nama_lengkap, kamar.nama_kamar')
                                    ->join('users', 'users.id_user = reservasi.id_user')
                                    ->join('kamar', 'kamar.id_kamar = reservasi.id_kamar')
                                    ->orderBy('tgl_pemesanan', 'DESC')
                                    ->findAll();

        $data = [
            'title'   => 'Kelola Reservasi - Admin',
            'booking' => $dataBooking
        ];

        return view('admin/reservasi', $data);
    }
    // ==========================================================
    // 2. PROSES UBAH STATUS (Action Form)
    // ==========================================================
    public function updateStatus($id)
    {
        $reservasiModel = new ReservasiModel();
        
        // Ambil status baru dari form
        $statusBaru = $this->request->getPost('status');

        // Update database
        $reservasiModel->update($id, ['status' => $statusBaru]);

        // Kembali ke halaman reservasi dengan pesan sukses
        return redirect()->to('/admin/reservasi')->with('success', 'Status pesanan berhasil diperbarui!');
    }
    // ==========================================================
    // 3. HALAMAN LAPORAN / PESAN
    // ==========================================================
    public function laporan()
    {
        $pesanModel = new PesanModel();

        // Ambil semua pesan, urutkan dari yang terbaru
        $data = [
            'title' => 'Laporan Masuk - Admin',
            'pesan' => $pesanModel->orderBy('status_pesan', 'ASC') // Yang 'Menunggu' di atas
                                ->orderBy('tgl_kirim', 'DESC')
                                ->findAll()
        ];

        return view('admin/laporan', $data);
    }
    // ==========================================================
    // 4. PROSES BALAS PESAN
    // ==========================================================
    public function balasPesan()
    {
        $pesanModel = new PesanModel();

        $id_pesan = $this->request->getPost('id_pesan');
        $balasan  = $this->request->getPost('balasan');

        // Update Database: Isi balasan dan ubah status jadi 'Dibalas'
        $pesanModel->update($id_pesan, [
            'balasan'      => $balasan,
            'status_pesan' => 'Dibalas'
        ]);

        return redirect()->to('/admin/laporan')->with('success', 'Balasan berhasil dikirim ke user.');
    }   
    // ==========================================================
    // 5. HALAMAN KELOLA USER (Tampilkan Daftar)
    // ==========================================================
    public function users()
    {
        $userModel = new UserModel();

        $data = [
            'title' => 'Kelola Pengguna - Admin',
            'users' => $userModel->findAll()
        ];

        return view('admin/users', $data);
    }
    // ==========================================================
    // 6. PROSES EDIT USER (Update Database)
    // ==========================================================
    public function updateUser()
    {
        $userModel = new UserModel();
        
        $id_user = $this->request->getPost('id_user');
        
        // Update Data (TANPA ROLE)
        $dataUpdate = [
            'nama_lengkap' => $this->request->getPost('nama'),
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'no_telepon'   => $this->request->getPost('telepon')
            // 'role' dihapus dari sini agar tidak bisa diubah
        ];

        // Cek jika Admin mengisi password baru
        $passBaru = $this->request->getPost('password');
        if (!empty($passBaru)) {
            $dataUpdate['password'] = password_hash($passBaru, PASSWORD_DEFAULT);
        }

        $userModel->update($id_user, $dataUpdate);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }
    // ==========================================================
    // 7. PROSES HAPUS USER
    // ==========================================================
    public function deleteUser($id)
    {
        $userModel = new UserModel();
        
        // Mencegah admin menghapus akunnya sendiri yang sedang login
        if ($id == session()->get('id_user')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $userModel->delete($id);
        
        return redirect()->to('/admin/users')->with('success', 'Akun pengguna berhasil dihapus permanen.');
    }
}   

