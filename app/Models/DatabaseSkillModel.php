<?php

namespace App\Models;

use CodeIgniter\Model;

class DatabaseSkillModel extends Model
{
    protected $table = 'database_skill';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'persentase', 'icon', 'warna', 'urutan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all database skills ordered by urutan
     */
    public function getAllDatabaseSkills()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}

