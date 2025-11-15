<?php

namespace App\Models;

use CodeIgniter\Model;

class FrameworkModel extends Model
{
    protected $table = 'framework';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'level', 'icon', 'warna', 'urutan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all framework ordered by urutan
     */
    public function getAllFramework()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}

