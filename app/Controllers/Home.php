<?php

namespace App\Controllers;

use App\Models\KamarModel;

class Home extends BaseController
{
    public function index()
    {
        $kamarModel = new KamarModel();

        $data = [
            'title' => 'Anugrah Hotel - Staycation Impian',
            // Mengambil semua data kamar dari tabel 'kamar'
            'kamar' => $kamarModel->findAll() 
        ];

        return view('dashboard', $data);
    }
}