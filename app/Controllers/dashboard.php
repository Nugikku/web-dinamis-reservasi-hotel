<?php

namespace App\Controllers;

use App\Models\ReservasiModel;
use App\Models\PesanModel;

class Dashboard extends BaseController
{
    public function user()
    {
        // 1. Cek apakah user sudah login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $reservasiModel = new ReservasiModel();
        $pesanModel = new PesanModel();
        
        $id_user = session()->get('id_user');
        $email_user = session()->get('email');

        // 2. Ambil Riwayat Booking (Join ke tabel kamar untuk dapat nama kamar)
        $riwayatBooking = $reservasiModel->select('reservasi.*, kamar.nama_kamar, kamar.gambar')
                                        ->join('kamar', 'kamar.id_kamar = reservasi.id_kamar')
                                        ->where('reservasi.id_user', $id_user)
                                        ->orderBy('reservasi.tgl_pemesanan', 'DESC')
                                        ->findAll();

        // 3. Ambil Riwayat Pesan (Berdasarkan email atau id_user)
        // pakai groupStart/end agar bisa ambil berdasarkan ID user ATAU Email
        $riwayatPesan = $pesanModel->groupStart()
                                        ->where('id_user', $id_user)
                                        ->orWhere('email_pengirim', $email_user)
                                        ->groupEnd()
                                        ->orderBy('tgl_kirim', 'DESC')
                                        ->findAll();

        $data = [
            'title'    => 'Dashboard Saya - Anugrah Hotel',
            'booking'  => $riwayatBooking,
            'messages' => $riwayatPesan
        ];

        return view('user_dashboard', $data);
    }
}