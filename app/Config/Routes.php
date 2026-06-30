<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// --- Rute Publik (Akses Pengguna) ---
$routes->get('/', 'Home::index');
$routes->get('profil', 'Home::profil');
$routes->get('kegiatan', 'Home::kegiatan');
$routes->get('download', 'Home::download');
$routes->get('aspirasi', 'Aspirasi::index');
$routes->post('aspirasi/kirim', 'Aspirasi::kirim');

// --- Rute Autentikasi ---
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/logout', 'Login::logout');

// --- Rute Admin (Dashboard & CRUD) ---
$routes->group('dashboard', function($routes) {
    // Utama
    $routes->get('/', 'Dashboard::index');

    // Aspirasi
    $routes->get('aspirasi', 'AdminAspirasi::index');
    $routes->get('aspirasi/hapus/(:num)', 'AdminAspirasi::hapus/$1');

    // Pengurus
    $routes->get('pengurus', 'AdminPengurus::index');
    $routes->post('pengurus/save', 'AdminPengurus::save');
    $routes->post('pengurus/update', 'AdminPengurus::update');
    $routes->get('pengurus/hapus/(:num)', 'AdminPengurus::hapus/$1'); // <-- Ini yang tadi terlewat

    // Kegiatan
    $routes->get('kegiatan', 'AdminKegiatan::index');
    $routes->post('kegiatan/simpan', 'AdminKegiatan::simpan');
    $routes->post('kegiatan/update', 'AdminKegiatan::update'); 
    $routes->get('kegiatan/hapus/(:num)', 'AdminKegiatan::hapus/$1');

    // Berkas / Download
    $routes->get('berkas', 'AdminBerkas::index');
    $routes->post('berkas/simpan', 'AdminBerkas::simpan');
    $routes->get('berkas/hapus/(:num)', 'AdminBerkas::hapus/$1');
});