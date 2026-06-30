<?php

namespace App\Models;

use CodeIgniter\Model;

class BerkasModel extends Model
{
    protected $table            = 'berkas';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_berkas', 'deskripsi', 'kategori', 'ukuran', 'tipe_file', 'file_path'];
}