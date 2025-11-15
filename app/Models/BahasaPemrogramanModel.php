<?php

namespace App\Models;

use CodeIgniter\Model;

class BahasaPemrogramanModel extends Model
{
    protected $table = 'bahasa_pemrograman';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'level', 'persentase', 'icon', 'warna', 'urutan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all bahasa pemrograman ordered by urutan
     */
    public function getAllBahasaPemrograman()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}

