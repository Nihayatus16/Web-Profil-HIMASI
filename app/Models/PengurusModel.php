<?php

namespace App\Models;

use CodeIgniter\Model;

class PengurusModel extends Model
{
    // Cek kembali nama tabel di database kamu. 
    // Berdasarkan screenshot kamu sebelumnya, sepertinya namanya 'struktur_organisasi'. 
    // Jika namanya memang 'pengurus', ganti tulisan 'struktur_organisasi' di bawah menjadi 'pengurus'.
    protected $table            = 'struktur_organisasi'; 
    
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    
    // Kolom-kolom yang boleh diisi
    protected $allowedFields    = ['nama', 'jabatan', 'divisi', 'angkatan', 'foto'];
}