<?php

namespace App\Controllers;

use App\Models\KamarModel;
use App\Models\ReservasiModel;
use Dompdf\Dompdf;

class Kamar extends BaseController
{
    // =================================================================
    // 1. FUNGSI DETAIL KAMAR (Agar halaman detail bisa dibuka)
    // =================================================================
    public function detail($id)
    {
        $kamarModel = new KamarModel();
        $kamar = $kamarModel->find($id);

        // Jika kamar tidak ditemukan
        if (!$kamar) {
            return redirect()->to('/');
        }

        $data = [
            'title' => 'Detail - ' . $kamar['nama_kamar'],
            'kamar' => $kamar
        ];

        return view('detail_kamar', $data);
    }

    // =================================================================
    // 2. FUNGSI PROSES BOOKING (Simpan ke Database)
    // =================================================================
    public function prosesBooking()
    {
        // Cek Login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request = \Config\Services::request();
        $reservasiModel = new ReservasiModel();
        $kamarModel = new KamarModel();

        // Ambil Data Input
        $id_kamar = $request->getPost('id_kamar');
        $checkin  = $request->getPost('checkin');
        $checkout = $request->getPost('checkout');
        $jml_kamar = (int) $request->getPost('jml_kamar');
        $ambilSarapan = $request->getPost('sarapan') ? 1 : 0;

        // Validasi Durasi
        $tgl1 = new \DateTime($checkin);
        $tgl2 = new \DateTime($checkout);
        $diff = $tgl1->diff($tgl2);
        $durasi = (int) $diff->days;

        if ($durasi < 1) {
            return redirect()->back()->with('error', 'Tanggal Check-out harus lebih besar dari Check-in.');
        }

        // Hitung Ulang Biaya (Server Side)
        $dataKamar = $kamarModel->find($id_kamar);
        $biayaKamar = $dataKamar['harga_per_malam'] * $jml_kamar * $durasi;
        $biayaSarapan = ($ambilSarapan == 1) ? (100000 * $jml_kamar * $durasi) : 0;
        $grandTotal = $biayaKamar + $biayaSarapan;

        // Data Simpan
        $dataSimpan = [
            'id_user'       => session()->get('id_user'),
            'id_kamar'      => $id_kamar,
            'tgl_checkin'   => $checkin,
            'tgl_checkout'  => $checkout,
            'jumlah_kamar'  => $jml_kamar,
            'total_biaya'   => $grandTotal,
            'sarapan'       => $ambilSarapan,
            'status'        => 'Pending'
        ];

        // Simpan & Redirect ke Pembayaran
        $reservasiModel->save($dataSimpan);
        $newID = $reservasiModel->getInsertID();

        return redirect()->to('kamar/pembayaran/' . $newID);
    }

    // =================================================================
    // 3. FUNGSI HALAMAN NOTA (Tampilan Web)
    // =================================================================
    public function pembayaran($id)
    {
        $reservasiModel = new ReservasiModel();
        
        // Ambil data transaksi lengkap (Join User & Kamar)
        $transaksi = $reservasiModel->select('reservasi.*, kamar.nama_kamar, kamar.tipe_kamar, users.nama_lengkap, users.email')
                                    ->join('kamar', 'kamar.id_kamar = reservasi.id_kamar')
                                    ->join('users', 'users.id_user = reservasi.id_user')
                                    ->where('reservasi.id_reservasi', $id)
                                    ->first();

        // Validasi Akses (Hanya pemilik data yang boleh lihat)
        if (!$transaksi || $transaksi['id_user'] != session()->get('id_user')) {
            return redirect()->to('/');
        }

        $data = [
            'title' => 'Invoice Pembayaran',
            'trx'   => $transaksi
        ];

        return view('pembayaran', $data);
    }

    // =================================================================
    // 4. FUNGSI DOWNLOAD PDF
    // =================================================================
    public function cetakPDF($id)
    {
        $reservasiModel = new ReservasiModel();
        
        $transaksi = $reservasiModel->select('reservasi.*, kamar.nama_kamar, kamar.tipe_kamar, users.nama_lengkap')
                                    ->join('kamar', 'kamar.id_kamar = reservasi.id_kamar')
                                    ->join('users', 'users.id_user = reservasi.id_user')
                                    ->where('reservasi.id_reservasi', $id)
                                    ->first();

        if (!$transaksi || $transaksi['id_user'] != session()->get('id_user')) {
            return redirect()->to('/');
        }

        // Render View ke HTML
        $html = view('invoice_pdf', ['trx' => $transaksi]);

        // Buat PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("Invoice_AnugrahHotel_" . $id . ".pdf", array("Attachment" => 1));
    }
}