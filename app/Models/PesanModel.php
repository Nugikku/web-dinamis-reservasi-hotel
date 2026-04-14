<?php

namespace App\Models;

use CodeIgniter\Model;

class PesanModel extends Model
{
    protected $table            = 'pesan';
    protected $primaryKey       = 'id_pesan';
    
    protected $allowedFields    = [
        'id_user', 
        'nama_pengirim', 
        'email_pengirim', 
        'isi_pesan', 
        'balasan', 
        'status_pesan'
    ];
    
    protected $useTimestamps    = true;
    protected $createdField     = 'tgl_kirim';
    protected $updatedField     = '';
}