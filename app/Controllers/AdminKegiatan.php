<?php
namespace App\Controllers;
use App\Models\KegiatanModel;

class AdminKegiatan extends BaseController {
    public function index() {
        if(!session()->get('logged_in')) return redirect()->to('/login');
        $model = new KegiatanModel();
        $data['kegiatan'] = $model->orderBy('tanggal_pelaksanaan', 'DESC')->findAll();
        return view('dashboard/kegiatan', $data);
    }

    public function simpan() {
        $model = new KegiatanModel();
        $model->save([
            'judul'               => $this->request->getPost('judul'),
            'kategori'            => $this->request->getPost('kategori'),
            'tanggal_pelaksanaan' => $this->request->getPost('tanggal'),
            'deskripsi'           => $this->request->getPost('deskripsi'),
        ]);
        return redirect()->to('dashboard/kegiatan')->with('success', 'Kegiatan baru berhasil ditambahkan!');
    }

    public function update() {
        $model = new KegiatanModel();
        $id = $this->request->getPost('id');
        $model->update($id, [
            'judul'               => $this->request->getPost('judul'),
            'kategori'            => $this->request->getPost('kategori'),
            'tanggal_pelaksanaan' => $this->request->getPost('tanggal'),
            'deskripsi'           => $this->request->getPost('deskripsi'),
        ]);
        return redirect()->to('dashboard/kegiatan')->with('success', 'Data kegiatan berhasil diperbarui!');
    }

    public function hapus($id) {
        $model = new KegiatanModel();
        $model->delete($id);
        return redirect()->to('dashboard/kegiatan')->with('success', 'Kegiatan berhasil dihapus!');
    }
}