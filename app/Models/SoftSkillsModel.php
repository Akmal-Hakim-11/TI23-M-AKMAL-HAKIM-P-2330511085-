<?php

namespace App\Models;

use CodeIgniter\Model;

class SoftSkillsModel extends Model
{
    protected $table = 'soft_skills';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'deskripsi', 'icon', 'urutan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all soft skills ordered by urutan
     */
    public function getAllSoftSkills()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}

