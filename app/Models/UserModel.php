<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';

    protected $allowedFields    = [
        'nama_lengkap', 
        'username', 
        'email', 
        'no_telepon', 
        'password', 
    ];
    
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';

    protected $updatedField     = ''; // Kosongkan agar CI4 tidak mencari kolom updated_at
}