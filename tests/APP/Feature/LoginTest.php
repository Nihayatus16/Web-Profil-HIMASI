<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class LoginTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    // Skenario 1: Menguji halaman login bisa diakses (HTTP 200)
    public function testHalamanLoginBisaDiakses()
    {
        $result = $this->get('/login');
        
        $result->assertStatus(200);
        $result->assertSee('Login');
    }

    // Skenario 2: Menguji proses login gagal (Username salah)
    public function testLoginGagalUsernameTidakDitemukan()
    {
        $result = $this->call('post', '/login/auth', [
            'username' => 'admin_ngasal',
            'password' => 'password_ngasal'
        ]);

        // Hasil yang diharapkan: Kembali ke login dan bawa pesan error
        $result->assertRedirectTo('login');
        $result->assertSessionHas('msg', 'Username tidak ditemukan di sistem!');
    }

    // Skenario 3: Menguji proses login berhasil dengan data ASLI
    public function testLoginBerhasilDenganDataValid()
    {
        // Menggunakan data asli dari database db_himasi
        $result = $this->call('post', '/login/auth', [
            'username' => 'admin_himasi',
            'password' => 'admin123'
        ]);

        // Hasil yang diharapkan: Redirect ke dashboard dan session 'logged_in' bernilai true
        $result->assertRedirectTo('dashboard');
        $result->assertSessionHas('logged_in', true);
    }
}