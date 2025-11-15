<?php

namespace App\Models;

use CodeIgniter\Model;

class StatistikModel extends Model
{
    protected $table = 'statistik';
    protected $primaryKey = 'id';
    protected $allowedFields = ['label', 'nilai', 'icon', 'urutan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all statistik ordered by urutan
     */
    public function getAllStatistik()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}

