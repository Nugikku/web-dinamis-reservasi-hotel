<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    // Tampilkan Halaman Login
    public function login()
    {
        // Jika sudah login, lempar ke home
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('login'); // Memanggil app/Views/login.php
    }

    // Tampilkan Halaman Daftar
    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('daftar'); // Memanggil app/Views/daftar.php
    }

    // Proses Register
    public function prosesRegister()
    {
        $userModel = new UserModel();

        // Validasi input
        if (!$this->validate([
            'fullname' => 'required',
            'username' => 'required|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'confirm_password' => 'matches[password]'
        ])) {
            // Jika validasi gagal, kembalikan ke form daftar dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan ke database
        $userModel->save([
            'nama_lengkap' => $this->request->getVar('fullname'),
            'username'     => $this->request->getVar('username'),
            'email'        => $this->request->getVar('email'),
            'no_telepon'   => $this->request->getVar('phone'),
            'password'     => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role'         => 'tamu'
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Proses Login
    public function prosesLogin()
    {
        $session = session();
        $model = new UserModel();
        
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        
        $data = $model->where('email', $email)->first();
        
        if ($data) {
            $pass = $data['password'];
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'id_user'       => $data['id_user'],
                    'nama_lengkap'  => $data['nama_lengkap'],
                    'username'      => $data['username'],
                    'email'         => $data['email'],
                    'role'          => $data['role'],
                    'isLoggedIn'    => TRUE
                ];
                $session->set($ses_data);
                
                // Cek Role
                if($data['role'] == 'admin'){
                    return redirect()->to('/admin');
                } else {
                    return redirect()->to('/');
                }

            } else {
                return redirect()->back()->with('error', 'Password salah.');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}