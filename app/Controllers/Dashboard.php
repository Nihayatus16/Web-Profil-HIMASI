<?php

namespace App\Controllers;

use App\Models\AspirasiModel;
use App\Models\PengurusModel;
use App\Models\KegiatanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Cek apakah user sudah login
        if(!session()->get('logged_in')) return redirect()->to('/login');

        // Panggil semua model
        $aspirasiModel = new AspirasiModel();
        $pengurusModel = new PengurusModel();
        $kegiatanModel = new KegiatanModel();

        // Hitung total data
        $data = [
            'total_aspirasi' => $aspirasiModel->countAllResults(),
            'total_pengurus' => $pengurusModel->countAllResults(),
            'total_kegiatan' => $kegiatanModel->countAllResults()
        ];

        return view('dashboard/index', $data);
    }
}