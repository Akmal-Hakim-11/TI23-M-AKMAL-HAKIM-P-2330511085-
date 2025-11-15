<?php

namespace App\Models;

use CodeIgniter\Model;

class SertifikasiModel extends Model
{
    protected $table = 'sertifikasi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_sertifikat', 'penerbit', 'tahun', 'deskripsi'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all sertifikasi
     */
    public function getAllSertifikasi()
    {
        return $this->findAll();
    }
}

