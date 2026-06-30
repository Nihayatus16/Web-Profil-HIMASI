<?php

namespace App\Models;

use CodeIgniter\Model;

class StrukturModel extends Model
{
    protected $table            = 'struktur_organisasi';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama', 'jabatan', 'divisi', 'angkatan', 'foto'];
}