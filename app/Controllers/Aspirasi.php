<?php

namespace App\Controllers;

use App\Models\AspirasiModel;

class Aspirasi extends BaseController
{
    // 1. Fungsi untuk menampilkan halaman form di depan (frontend)
    public function index()
    {
        return view('aspirasi'); // Mengarah ke file app/Views/aspirasi.php
    }

    // 2. Fungsi untuk menangkap kiriman form dari mahasiswa dan menyimpannya ke database
    public function kirim()
    {
        $aspirasiModel = new AspirasiModel();

        // Mengambil data dari inputan form
        $aspirasiModel->save([
            'nama'       => $this->request->getPost('nama') ? $this->request->getPost('nama') : 'Anonim',
            'email'      => $this->request->getPost('email'),
            'kategori'   => $this->request->getPost('kategori'),
            'pesan'      => $this->request->getPost('pesan'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Kembalikan ke halaman wadah aspirasi dengan pesan sukses
        return redirect()->to('/aspirasi')->with('success', 'Aspirasi kamu berhasil dikirim! Terima kasih atas kontribusinya.');
    }
}