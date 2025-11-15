<?php

namespace App\Models;

use CodeIgniter\Model;

class ProyekModel extends Model
{
    protected $table = 'proyek';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_proyek', 'jenis', 'tahun', 'deskripsi', 
        'teknologi', 'icon', 'highlight'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all proyek
     */
    public function getAllProyek()
    {
        return $this->findAll();
    }
    
    /**
     * Helper method to parse teknologi (separated by ||)
     */
    public function parseArray($data)
    {
        if (empty($data)) {
            return [];
        }
        return explode('||', $data);
    }
}

