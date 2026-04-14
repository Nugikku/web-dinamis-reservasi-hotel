<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservasiModel extends Model
{
    protected $table            = 'reservasi';
    protected $primaryKey       = 'id_reservasi';
    protected $allowedFields    = ['id_user', 'id_kamar', 'tgl_checkin', 'tgl_checkout', 'jumlah_kamar', 'total_biaya', 'sarapan', 'status'];
    protected $useTimestamps    = true;
    protected $createdField     = 'tgl_pemesanan';
    protected $updatedField     = '';

    // untuk mengambil data reservasi lengkap dengan nama user dan nama kamar (JOIN)
    public function getReservasiLengkap()
    {
        return $this->select('reservasi.*, users.nama_lengkap, kamar.nama_kamar')
                    ->join('users', 'users.id_user = reservasi.id_user')
                    ->join('kamar', 'kamar.id_kamar = reservasi.id_kamar')
                    ->orderBy('tgl_pemesanan', 'DESC')
                    ->findAll();
    }
}