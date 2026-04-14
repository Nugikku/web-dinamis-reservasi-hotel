<?php

namespace App\Controllers;

use App\Models\PesanModel;

class Kontak extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Kontak Kami - Anugrah Hotel'
        ];
        return view('kontak', $data);
    }

    public function kirim()
    {
        $pesanModel = new PesanModel();

        // Validasi Input
        if (!$this->validate([
            'nama'  => 'required',
            'email' => 'required|valid_email',
            'pesan' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi semua data dengan benar.');
        }

        // Simpan ke Database
        $pesanModel->save([
            'id_user'        => session()->get('id_user'),
            
            'nama_pengirim'  => $this->request->getPost('nama'),
            'email_pengirim' => $this->request->getPost('email'),
            'isi_pesan'      => $this->request->getPost('pesan'),
            'status_pesan'   => 'Menunggu'
        ]);

        // Kembalikan ke halaman kontak dengan pesan sukses
        return redirect()->to('/kontak')->with('success', 'Pesan Anda telah terkirim! Tim kami akan segera menghubungi Anda.');
    }
}

