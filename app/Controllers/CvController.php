<?php

namespace App\Controllers;

use App\Models\ProfilModel;
use App\Models\StatistikModel;
use App\Models\PendidikanModel;
use App\Models\SertifikasiModel;
use App\Models\PengalamanMagangModel;
use App\Models\OrganisasiModel;
use App\Models\ProyekModel;
use App\Models\BahasaPemrogramanModel;
use App\Models\FrameworkModel;
use App\Models\DatabaseSkillModel;
use App\Models\ToolsModel;
use App\Models\SoftSkillsModel;
use App\Models\BahasaModel;

class CvController extends BaseController
{
    // Cache time in seconds (5 minutes = 300, untuk development)
    // Ubah ke 3600 (1 jam) saat production
    private $cacheTime = 300;
    
    public function __construct()
    {
        helper('cache');
    }
    /**
     * Halaman Home/CV
     * Menampilkan data diri secara lengkap
     */
    public function index()
    {
        $profilModel = new ProfilModel();
        $statistikModel = new StatistikModel();
        
        // Cache data untuk performa lebih cepat
        $profil = cache_remember('cv_profil', $this->cacheTime, function() use ($profilModel) {
            $result = $profilModel->getProfil();
            if ($result === null) {
                log_message('error', 'Profil data is null - check database connection and table');
            }
            return $result;
        });
        
        $statistik = cache_remember('cv_statistik', $this->cacheTime, function() use ($statistikModel) {
            return $statistikModel->getAllStatistik() ?: [];
        });
        
        // Ensure profil is not null to prevent errors in view
        if ($profil === null) {
            $profil = [];
        }
        
        $data = [
            'title' => 'Home - CV Pribadi',
            'profil' => $profil,
            'statistik' => $statistik,
            'profilFooter' => $profil // For footer
        ];
        
        return view('home', $data);
    }
    
    /**
     * Halaman Riwayat Pendidikan
     * Menampilkan riwayat pendidikan formal dan sertifikasi
     */
    public function pendidikan()
    {
        $pendidikanModel = new PendidikanModel();
        $sertifikasiModel = new SertifikasiModel();
        $profilModel = new ProfilModel();
        
        // Cache data
        $pendidikanData = cache_remember('cv_pendidikan', $this->cacheTime, function() use ($pendidikanModel) {
            return $pendidikanModel->getAllPendidikan();
        });
        
        $sertifikasiData = cache_remember('cv_sertifikasi', $this->cacheTime, function() use ($sertifikasiModel) {
            return $sertifikasiModel->getAllSertifikasi();
        });
        
        $profil = cache_remember('cv_profil', $this->cacheTime, function() use ($profilModel) {
            return $profilModel->getProfil();
        });
        
        $data = [
            'title' => 'Riwayat Pendidikan - CV Pribadi',
            'pendidikan' => $pendidikanData,
            'sertifikasi' => $sertifikasiData,
            'pendidikanModel' => $pendidikanModel, // For helper methods
            'profilFooter' => $profil // For footer
        ];
        
        return view('pendidikan', $data);
    }
    
    /**
     * Halaman Pengalaman
     * Menampilkan pengalaman kerja, organisasi, magang, dan proyek
     */
    public function pengalaman()
    {
        $magangModel = new PengalamanMagangModel();
        $organisasiModel = new OrganisasiModel();
        $proyekModel = new ProyekModel();
        $profilModel = new ProfilModel();
        
        // Cache data
        $magangData = cache_remember('cv_magang', $this->cacheTime, function() use ($magangModel) {
            return $magangModel->getAllMagang();
        });
        
        $organisasiData = cache_remember('cv_organisasi', $this->cacheTime, function() use ($organisasiModel) {
            return $organisasiModel->getAllOrganisasi();
        });
        
        $proyekData = cache_remember('cv_proyek', $this->cacheTime, function() use ($proyekModel) {
            return $proyekModel->getAllProyek();
        });
        
        $profil = cache_remember('cv_profil', $this->cacheTime, function() use ($profilModel) {
            return $profilModel->getProfil();
        });
        
        $data = [
            'title' => 'Pengalaman - CV Pribadi',
            'magang' => $magangData,
            'organisasi' => $organisasiData,
            'proyek' => $proyekData,
            'magangModel' => $magangModel, // For helper methods
            'proyekModel' => $proyekModel,  // For helper methods
            'profilFooter' => $profil // For footer
        ];
        
        return view('pengalaman', $data);
    }
    
    /**
     * Halaman Skills/Keahlian
     * Menampilkan keahlian teknis, tools, dan soft skills
     */
    public function skills()
    {
        $bahasaPemrogramanModel = new BahasaPemrogramanModel();
        $frameworkModel = new FrameworkModel();
        $databaseSkillModel = new DatabaseSkillModel();
        $toolsModel = new ToolsModel();
        $softSkillsModel = new SoftSkillsModel();
        $bahasaModel = new BahasaModel();
        $profilModel = new ProfilModel();
        
        // Cache data untuk performa
        $bahasaPemrograman = cache_remember('cv_bahasa_pemrograman', $this->cacheTime, function() use ($bahasaPemrogramanModel) {
            return $bahasaPemrogramanModel->getAllBahasaPemrograman();
        });
        
        $frameworks = cache_remember('cv_frameworks', $this->cacheTime, function() use ($frameworkModel) {
            return $frameworkModel->getAllFramework();
        });
        
        $databases = cache_remember('cv_databases', $this->cacheTime, function() use ($databaseSkillModel) {
            return $databaseSkillModel->getAllDatabaseSkills();
        });
        
        $tools = cache_remember('cv_tools', $this->cacheTime, function() use ($toolsModel) {
            return $toolsModel->getAllTools();
        });
        
        $softSkills = cache_remember('cv_soft_skills', $this->cacheTime, function() use ($softSkillsModel) {
            return $softSkillsModel->getAllSoftSkills();
        });
        
        $bahasa = cache_remember('cv_bahasa', $this->cacheTime, function() use ($bahasaModel) {
            return $bahasaModel->getAllBahasa();
        });
        
        $profil = cache_remember('cv_profil', $this->cacheTime, function() use ($profilModel) {
            return $profilModel->getProfil();
        });
        
        $data = [
            'title' => 'Keahlian & Skills - CV Pribadi',
            'bahasa_pemrograman' => $bahasaPemrograman,
            'frameworks' => $frameworks,
            'databases' => $databases,
            'tools' => $tools,
            'soft_skills' => $softSkills,
            'bahasa' => $bahasa,
            'profilFooter' => $profil // For footer
        ];
        
        return view('skills', $data);
    }
    
    /**
     * Clear semua cache CV
     * Akses via: /clear-cache
     */
    public function clearCache()
    {
        cache_flush();
        return redirect()->to('/')->with('message', 'Cache berhasil dibersihkan!');
    }
}
