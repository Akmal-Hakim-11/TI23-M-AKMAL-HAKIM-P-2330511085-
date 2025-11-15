<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanMagangModel extends Model
{
    protected $table = 'pengalaman_magang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'posisi', 'perusahaan', 'lokasi', 'bulan_mulai', 'tahun_mulai',
        'bulan_selesai', 'tahun_selesai', 'deskripsi', 'teknologi'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all pengalaman magang
     */
    public function getAllMagang()
    {
        return $this->findAll();
    }
    
    /**
     * Helper method to parse array data (separated by ||)
     */
    public function parseArray($data)
    {
        if (empty($data)) {
            return [];
        }
        return explode('||', $data);
    }
}

