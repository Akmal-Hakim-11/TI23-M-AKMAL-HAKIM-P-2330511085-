<?php

namespace App\Models;

use CodeIgniter\Model;

class BahasaModel extends Model
{
    protected $table = 'bahasa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'level', 'bintang', 'icon_bendera', 'warna', 'urutan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all bahasa ordered by urutan
     */
    public function getAllBahasa()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}

