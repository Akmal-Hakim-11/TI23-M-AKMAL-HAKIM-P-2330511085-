<?php

namespace App\Models;

use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table = 'pendidikan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_institusi', 'jenis_pendidikan', 'lokasi', 'jurusan', 
        'tahun_mulai', 'tahun_selesai', 'ipk_nilai', 'prestasi', 
        'fokus_pembelajaran', 'status', 'urutan'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get all pendidikan ordered by urutan
     */
    public function getAllPendidikan()
    {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
    
    /**
     * Helper method to parse prestasi (separated by ||)
     */
    public function parseArray($data)
    {
        if (empty($data)) {
            return [];
        }
        return explode('||', $data);
    }
}

