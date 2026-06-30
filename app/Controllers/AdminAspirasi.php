<?php
namespace App\Controllers;
use App\Models\AspirasiModel;

class AdminAspirasi extends BaseController {
    
    public function index() {
        // Cek sesi login admin
        if(!session()->get('logged_in')) return redirect()->to('/login');
        
        $model = new AspirasiModel();
        // Menampilkan data terbaru di urutan paling atas
        $data['aspirasi'] = $model->orderBy('created_at', 'DESC')->findAll();
        
        return view('dashboard/aspirasi', $data);
    }

    public function hapus($id) {
        $model = new AspirasiModel();
        $model->delete($id);
        
        return redirect()->to('dashboard/aspirasi')->with('success', 'Pesan aspirasi berhasil dihapus!');
    }
}