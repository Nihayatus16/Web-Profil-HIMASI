<?php

namespace App\Controllers;

use App\Models\StrukturModel;

class Profil extends BaseController
{
    public function index()
    {
        $model = new StrukturModel();
        
        // Mengambil semua data dari tabel struktur_organisasi
        $pengurusData = $model->findAll();
        
        // Menyiapkan array data untuk dikirim ke view
        $data = [
            'title'     => 'Profil & Struktur Organisasi',
            'deskripsi' => 'Informasi mengenai visi, misi, dan struktur kepengurusan HIMASI periode 2026.',
            'pengurus'  => $pengurusData ? $pengurusData : []
        ];
        
        // Memanggil file view profil.php yang ada di folder Views
        return view('profil', $data);
    }
}