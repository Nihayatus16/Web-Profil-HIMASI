<?php

namespace App\Models;

use CodeIgniter\Model;

class AspirasiModel extends Model
{
    protected $table            = 'aspirasi';
    protected $primaryKey       = 'id';
    
    // Kolom apa saja yang boleh diisi dari form
    protected $allowedFields    = ['nama', 'npm', 'departemen', 'subjek', 'pesan'];
    
    // Kita biarkan MySQL yang otomatis mengisi waktu (created_at)
    protected $useTimestamps    = false; 
}