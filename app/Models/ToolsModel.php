<?php

namespace App\Models;

use CodeIgniter\Model;

class ToolsModel extends Model
{
    protected $table = 'tools';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'icon', 'urutan'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all tools ordered by urutan
     */
    public function getAllTools()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}

