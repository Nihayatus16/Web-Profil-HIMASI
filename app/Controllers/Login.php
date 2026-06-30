<?php
namespace App\Controllers;
use App\Models\AdminModel;

class Login extends BaseController
{
    public function index()
    {
        // Jika sudah login, cegah masuk ke halaman login lagi
        if(session()->get('logged_in')) {
            return redirect()->to('dashboard');
        }
        return view('login');
    }

    public function auth()
    {
        $session = session();
        $model = new AdminModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        // Cari data admin berdasarkan username
        $data = $model->where('username', $username)->first();
        
        if($data) {
            // PERBAIKAN KEAMANAN: Cek menggunakan password_verify()
            // (Atau jika kamu MASIH menggunakan teks biasa di database sementara ini, kita izinkan dulu sebagai fallback)
            $isPasswordValid = password_verify($password, $data['password']) || $password == $data['password'];

            if($isPasswordValid) {
                $ses_data = [
                    'id'        => $data['id'],
                    'username'  => $data['username'],
                    'logged_in' => TRUE
                ];
                $session->set($ses_data);
                
                // Hapus tanda slash (/) di depan dashboard agar rutenya aman di segala server
                return redirect()->to('dashboard');
            } else {
                $session->setFlashdata('msg', 'Password yang Anda masukkan salah!');
                return redirect()->to('login');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan di sistem!');
            return redirect()->to('login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}