<?php
namespace App\Controllers;
use App\Models\BerkasModel;

class AdminBerkas extends BaseController {
    
    public function index() {
        if(!session()->get('logged_in')) return redirect()->to('/login');
        
        $model = new BerkasModel();
        $data['berkas'] = $model->orderBy('created_at', 'DESC')->findAll();
        
        return view('dashboard/berkas', $data);
    }

    public function simpan() {
        $model = new BerkasModel();
        
        $namaBerkas = $this->request->getPost('nama_berkas');
        $deskripsi  = $this->request->getPost('deskripsi');
        $linkUrl    = $this->request->getPost('link_url');
        $file       = $this->request->getFile('file_upload');

        // SKENARIO 1: JIKA USER MENGISI KOLOM LINK URL
        if (!empty($linkUrl)) {
            $model->save([
                'nama_berkas' => $namaBerkas,
                'deskripsi'   => $deskripsi,
                'tipe_file'   => 'link', // Tandai sebagai link
                'file_path'   => $linkUrl, // Simpan URL ke kolom file_path
                'ukuran'      => 'Tautan Eksternal'
            ]);
            return redirect()->to('dashboard/berkas')->with('success', 'Link tautan berhasil ditambahkan!');
        }

        // SKENARIO 2: JIKA USER MEMILIH UPLOAD FILE
        // Cek apakah ada file yang dipilih (error 4 berarti tidak ada file)
        if ($file && $file->getError() !== 4) {
            
            // Radar Error Server XAMPP
            if (!$file->isValid()) {
                return redirect()->to('dashboard/berkas')->with('error', 'Gagal dari server: ' . $file->getErrorString());
            }

            // Validasi Ukuran File (Maksimal 200 MB)
            if ($file->getSizeByUnit('mb') > 200) {
                return redirect()->to('dashboard/berkas')->with('error', 'Ukuran file terlalu besar! Maksimal 200 MB.');
            }

            // Keamanan Blacklist
            $ext = strtolower($file->getClientExtension());
            $file_berbahaya = ['php', 'php3', 'php4', 'phtml', 'exe', 'bat', 'sh', 'js'];
            if (in_array($ext, $file_berbahaya)) {
                return redirect()->to('dashboard/berkas')->with('error', 'DITOLAK! File jenis ini berbahaya.');
            }

            // Proses Simpan File
            if (!$file->hasMoved()) {
                $namaBaru = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $namaBaru);

                $size = (float) $file->getSizeByUnit('kb');
                $ukuran = ($size > 1024) ? round($size/1024, 2) . ' MB' : round($size, 2) . ' KB';

                $model->save([
                    'nama_berkas' => $namaBerkas,
                    'deskripsi'   => $deskripsi,
                    'tipe_file'   => $ext, 
                    'file_path'   => $namaBaru,
                    'ukuran'      => $ukuran
                ]);
                
                return redirect()->to('dashboard/berkas')->with('success', 'File berhasil diunggah!');
            }
        }

        // SKENARIO 3: JIKA KOSONG DUA-DUANYA
        return redirect()->to('dashboard/berkas')->with('error', 'Anda harus memilih File atau mengisi Link URL!');
    }

    public function hapus($id) {
        $model = new BerkasModel();
        $data = $model->find($id);
        
        if($data) {
            // Hapus file fisik HANYA JIKA BUKAN LINK
            if($data['tipe_file'] !== 'link' && file_exists(ROOTPATH . 'public/uploads/' . $data['file_path'])) {
                unlink(ROOTPATH . 'public/uploads/' . $data['file_path']);
            }
            $model->delete($id);
        }
        
        return redirect()->to('dashboard/berkas')->with('success', 'Data berhasil dihapus!');
    }
}