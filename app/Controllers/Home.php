<?php

namespace App\Controllers;

use App\Models\KegiatanModel;
use App\Models\PengurusModel;
use App\Models\BerkasModel;

class Home extends BaseController
{
    public function index()
    {
        $kegiatanModel = new KegiatanModel();
        $pengurusModel = new PengurusModel();

        // Ambil 3 kegiatan terbaru untuk ditampilkan di beranda
        $data['kegiatan'] = $kegiatanModel->orderBy('tanggal_pelaksanaan', 'DESC')->findAll(3);
        
        // Ambil seluruh data pengurus
        $data['pengurus'] = $pengurusModel->findAll();

        return view('beranda', $data);
    }

    public function profil() 
    { 
        $pengurusModel = new PengurusModel();
        
        // 1. KETAT: Hanya ambil data yang jabatannya persis "Ketua Umum"
        $data['ketua'] = $pengurusModel->where('jabatan', 'Ketua Umum')->first();

        // 2. KETAT: Hanya ambil data yang jabatannya persis "Wakil Ketua"
        $data['wakil'] = $pengurusModel->where('jabatan', 'Wakil Ketua')->first();

        // 3. Ambil seluruh data pengurus untuk dikelompokkan berdasarkan Divisi
        $semua_pengurus = $pengurusModel->findAll();
        $divisi_grouped = [];

        foreach ($semua_pengurus as $p) {
            $jabatan_bersih = ucwords(strtolower(trim($p['jabatan'])));
            
            // Lewati HANYA Ketua Umum dan Wakil Ketua tingkat himpunan agar tidak dobel di bawah
            if (in_array($jabatan_bersih, ['Ketua Umum', 'Wakil Ketua'])) {
                continue;
            }

            // STANDARISASI: Mengubah huruf depan jadi Kapital & hapus spasi sisa (Contoh: "komdigi " jadi "Komdigi")
            // Ini agar semua anggota dengan divisi yang sama otomatis masuk ke satu kotak yang sama
            $nama_divisi_bersih = ucwords(strtolower(trim($p['divisi'])));

            // Kelompokkan pengurus ke dalam array divisi masing-masing
            $divisi_grouped[$nama_divisi_bersih][] = $p;
        }

        $data['divisi_grouped'] = $divisi_grouped;

        return view('profil', $data); 
    }

    public function kegiatan() 
    { 
        $kegiatanModel = new KegiatanModel();
        $data['kegiatan'] = $kegiatanModel->orderBy('tanggal_pelaksanaan', 'DESC')->findAll();
        
        return view('kegiatan', $data); 
    }

    public function download() 
    { 
        $berkasModel = new BerkasModel();
        $data['daftar_berkas'] = $berkasModel->orderBy('created_at', 'DESC')->findAll();

        return view('download', $data); 
    }
}