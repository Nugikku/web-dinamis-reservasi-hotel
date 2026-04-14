<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth Routes
$routes->get('login', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->post('auth/prosesLogin', 'Auth::prosesLogin');
$routes->post('auth/prosesRegister', 'Auth::prosesRegister');
$routes->get('auth/logout', 'Auth::logout');

// Kamar Routes
$routes->get('kamar/detail/(:num)', 'Kamar::detail/$1');
$routes->post('kamar/prosesBooking', 'Kamar::prosesBooking');

// Halaman Nota Web
$routes->get('kamar/pembayaran/(:num)', 'Kamar::pembayaran/$1');

// Fungsi Download PDF
$routes->get('kamar/cetakpdf/(:num)', 'Kamar::cetakPDF/$1');

// Fasilitas Page
$routes->get('fasilitas', 'Fasilitas::index');

// Kontak Page
$routes->get('kontak', 'Kontak::index');
$routes->post('kontak/kirim', 'Kontak::kirim'); // Route untuk proses form

// Dashboard User
$routes->get('dashboard/user', 'Dashboard::user');

// GROUP ROUTES ADMIN
$routes->group('admin', ['filter' => 'adminAuth'], function($routes) {
    
    // Halaman Utama Admin (Dashboard)
    $routes->get('/', 'Admin::index');
    
});

// GROUP ROUTES ADMIN
$routes->group('admin', ['filter' => 'adminAuth'], function($routes) {
    
    // Dashboard  Admin
    $routes->get('/', 'Admin::index');
    
    $routes->get('reservasi', 'Admin::reservasi'); // Halaman List
    $routes->post('reservasi/update/(:num)', 'Admin::updateStatus/$1'); // Proses Update

    $routes->get('laporan', 'Admin::laporan');          // Halaman List
    $routes->post('laporan/balas', 'Admin::balasPesan');// Proses Balas

    $routes->get('users', 'Admin::users');
    $routes->post('users/update', 'Admin::updateUser'); // Route Update
    $routes->get('users/delete/(:num)', 'Admin::deleteUser/$1'); // Route Delete
    
});

