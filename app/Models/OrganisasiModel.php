<?php

namespace App\Models;

use CodeIgniter\Model;

class OrganisasiModel extends Model
{
    protected $table = 'organisasi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['posisi', 'nama_organisasi', 'periode', 'deskripsi', 'icon'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all organisasi
     */
    public function getAllOrganisasi()
    {
        return $this->findAll();
    }
}

