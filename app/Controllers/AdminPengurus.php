<?php

namespace App\Controllers;

use App\Models\PengurusModel; 

class AdminPengurus extends BaseController
{
    protected $pengurusModel;

    public function __construct()
    {
        $this->pengurusModel = new PengurusModel(); 
    }

    public function index()
    {
        if(!session()->get('logged_in')) return redirect()->to('/login');
        
        $data['pengurus'] = $this->pengurusModel->findAll();
        return view('dashboard/pengurus', $data);
    }

    public function save()
    {
        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(ROOTPATH . 'public/uploads', $namaFoto);
        } else {
            $namaFoto = 'default.jpg';
        }

        $this->pengurusModel->save([
            'nama'     => $this->request->getPost('nama'),
            'jabatan'  => $this->request->getPost('jabatan'),
            'divisi'   => $this->request->getPost('divisi'),
            'angkatan' => $this->request->getPost('angkatan'),
            'foto'     => $namaFoto
        ]);

        // PERBAIKAN: Menghapus tanda slash '/' di depan rute dashboard
        return redirect()->to('dashboard/pengurus')->with('success', 'Data pengurus berhasil ditambahkan!');
    }

    // FUNGSI UNTUK EDIT DATA
    public function update()
    {
        $id = $this->request->getPost('id');
        $dataLama = $this->pengurusModel->find($id);

        $fileFoto = $this->request->getFile('foto');
        
        // Cek apakah ada upload foto baru
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            // Hapus foto lama jika bukan default
            if ($dataLama['foto'] && $dataLama['foto'] != 'default.jpg' && file_exists(ROOTPATH . 'public/uploads/' . $dataLama['foto'])) {
                unlink(ROOTPATH . 'public/uploads/' . $dataLama['foto']);
            }
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(ROOTPATH . 'public/uploads', $namaFoto);
        } else {
            $namaFoto = $dataLama['foto']; // Jika tidak ada foto baru, gunakan foto lama
        }

        $this->pengurusModel->update($id, [
            'nama'     => $this->request->getPost('nama'),
            'jabatan'  => $this->request->getPost('jabatan'),
            'divisi'   => $this->request->getPost('divisi'),
            'angkatan' => $this->request->getPost('angkatan'),
            'foto'     => $namaFoto
        ]);

        // PERBAIKAN: Menghapus tanda slash '/' di depan rute dashboard
        return redirect()->to('dashboard/pengurus')->with('success', 'Data pengurus berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $data = $this->pengurusModel->find($id);
        if ($data) {
            if ($data['foto'] && $data['foto'] != 'default.jpg' && file_exists(ROOTPATH . 'public/uploads/' . $data['foto'])) {
                unlink(ROOTPATH . 'public/uploads/' . $data['foto']);
            }
            $this->pengurusModel->delete($id);
            // PERBAIKAN: Menghapus tanda slash '/' di depan rute dashboard
            return redirect()->to('dashboard/pengurus')->with('success', 'Data pengurus berhasil dihapus!');
        }
        // PERBAIKAN: Menghapus tanda slash '/' di depan rute dashboard
        return redirect()->to('dashboard/pengurus')->with('error', 'Data tidak ditemukan!');
    }
}