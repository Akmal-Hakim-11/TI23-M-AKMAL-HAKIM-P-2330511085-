<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilModel extends Model
{
    protected $table = 'profil';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'profesi', 'deskripsi', 'tanggal_lahir', 'lokasi', 
        'kewarganegaraan', 'email', 'telepon', 'linkedin', 'github', 'instagram', 'foto_profil'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    /**
     * Get profil data (first row)
     */
    public function getProfil()
    {
        try {
            // Use builder to ensure we get a result object
            $builder = $this->builder();
            $query = $builder->get();
            
            // Check if query was successful
            if ($query === false) {
                log_message('error', 'Database query failed for profil table');
                return null;
            }
            
            // Get first row safely
            $result = $query->getFirstRow('array');
            return $result ?: null;
        } catch (\Exception $e) {
            log_message('error', 'Error getting profil: ' . $e->getMessage());
            return null;
        } catch (\Throwable $e) {
            log_message('error', 'Fatal error getting profil: ' . $e->getMessage());
            return null;
        }
    }
}


