<?= $this->include('layout/header') ?>

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <i class="fas fa-graduation-cap text-6xl mb-4 drop-shadow-lg"></i>
        <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">Riwayat Pendidikan</h1>
        <p class="text-xl text-white">
            Perjalanan akademik dan prestasi pendidikan formal
        </p>
    </div>
</section>

<!-- Education Timeline -->
<section class="py-16 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <?php foreach ($pendidikan as $index => $pend): ?>
        <!-- Education Item -->
        <div class="relative pl-8 <?= $index < count($pendidikan) - 1 ? 'pb-12 border-l-4 border-purple-300' : '' ?>">
            <div class="absolute -left-4 top-0 w-8 h-8 bg-purple-600 rounded-full border-4 border-white shadow-lg flex items-center justify-center">
                <i class="fas <?= $pend['jenis_pendidikan'] == 'Universitas' ? 'fa-university' : 'fa-school' ?> text-white text-sm"></i>
            </div>
            
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 card-hover ml-6 transition-colors duration-300">
                <div class="flex flex-wrap items-center justify-between mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">
                            <?= esc($pend['nama_institusi']) ?>
                        </h3>
                        <p class="text-purple-600 font-semibold text-lg">
                            <i class="fas <?= $pend['jenis_pendidikan'] == 'Universitas' ? 'fa-university' : 'fa-school' ?> mr-2"></i>
                            <?= esc($pend['jenis_pendidikan']) ?>
                        </p>
                    </div>
                    <div class="<?= $pend['status'] == 'aktif' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' : 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300' ?> px-4 py-2 rounded-full font-semibold transition-colors">
                        <i class="fas <?= $pend['status'] == 'aktif' ? 'fa-spinner' : 'fa-calendar' ?> mr-2"></i>
                        <?= esc($pend['tahun_mulai']) ?> - <?= esc($pend['tahun_selesai']) ?><?= $pend['status'] == 'aktif' ? ' (Aktif)' : '' ?>
                    </div>
                </div>
                
                <div class="space-y-3 text-gray-700 dark:text-gray-300">
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-purple-600 mt-1 mr-3"></i>
                        <p><strong>Lokasi:</strong> <?= esc($pend['lokasi']) ?></p>
                    </div>
                    
                    <?php if (!empty($pend['jurusan'])): ?>
                    <div class="flex items-start">
                        <i class="fas fa-book text-purple-600 dark:text-purple-400 mt-1 mr-3 transition-colors"></i>
                        <p><strong class="dark:text-white"><?= $pend['jenis_pendidikan'] == 'Universitas' ? 'Program Studi' : 'Jurusan' ?>:</strong> <?= esc($pend['jurusan']) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($pend['ipk_nilai'])): ?>
                    <div class="flex items-start">
                        <i class="fas fa-star text-purple-600 dark:text-purple-400 mt-1 mr-3 transition-colors"></i>
                        <p><strong class="dark:text-white"><?= $pend['jenis_pendidikan'] == 'Universitas' ? 'IPK' : 'Nilai Rata-rata' ?>:</strong> <?= esc($pend['ipk_nilai']) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($pend['prestasi'])): ?>
                    <?php $prestasi = $pendidikanModel->parseArray($pend['prestasi']); ?>
                    <div class="flex items-start">
                        <i class="fas fa-award text-purple-600 dark:text-purple-400 mt-1 mr-3 transition-colors"></i>
                        <div>
                            <p class="font-semibold mb-2 dark:text-white transition-colors">Prestasi & Aktivitas:</p>
                            <ul class="list-disc list-inside space-y-1 ml-4">
                                <?php foreach ($prestasi as $p): ?>
                                <li><?= esc($p) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($pend['fokus_pembelajaran'])): ?>
                    <?php $fokus = $pendidikanModel->parseArray($pend['fokus_pembelajaran']); ?>
                    <div class="flex items-start">
                        <i class="fas fa-tasks text-purple-600 dark:text-purple-400 mt-1 mr-3 transition-colors"></i>
                        <div>
                            <p class="font-semibold mb-2 dark:text-white transition-colors">Mata Kuliah yang Telah Ditempuh:</p>
                            <div class="flex flex-wrap gap-2 mt-2">
                                <?php foreach ($fokus as $f): ?>
                                <span class="bg-purple-50 dark:bg-purple-900/40 text-purple-700 dark:text-purple-200 px-3 py-1 rounded-full text-sm transition-colors"><?= esc($f) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</section>

<!-- Certifications Section -->
<section class="py-16 bg-gray-100 dark:bg-slate-800 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4">
                <i class="fas fa-certificate text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Sertifikasi & Pelatihan
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($sertifikasi as $sert): ?>
            <div class="bg-white dark:bg-slate-700 rounded-xl shadow-lg dark:shadow-2xl dark:shadow-purple-500/10 p-6 card-hover transition-colors duration-300">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 p-3 rounded-lg mr-4">
                        <i class="fas fa-certificate text-purple-600 text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 dark:text-white"><?= esc($sert['nama_sertifikat']) ?></h4>
                        <p class="text-sm text-gray-600"><?= esc($sert['penerbit']) ?></p>
                    </div>
                </div>
                <p class="text-gray-700 dark:text-gray-300 text-sm mb-2">
                    <i class="fas fa-calendar-alt text-purple-600 mr-2"></i>
                    <strong>Tahun:</strong> <?= esc($sert['tahun']) ?>
                </p>
                <?php if (!empty($sert['deskripsi'])): ?>
                <p class="text-gray-600 text-sm mt-2"><?= esc($sert['deskripsi']) ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->include('layout/footer') ?>
