<?php

namespace App\Controllers;

class Fasilitas extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Fasilitas - Anugrah Hotel'
        ];
        return view('fasilitas', $data);
    }
}