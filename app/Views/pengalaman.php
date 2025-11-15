<?= $this->include('layout/header') ?>

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <i class="fas fa-briefcase text-6xl mb-4 drop-shadow-lg"></i>
        <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">Pengalaman</h1>
        <p class="text-xl text-white">
            Riwayat magang, organisasi, dan proyek yang pernah dikerjakan
        </p>
    </div>
</section>

<!-- Internship Section -->
<?php if (!empty($magang)): ?>
<section class="py-16 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                <i class="fas fa-user-graduate text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Pengalaman Magang
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid grid-cols-1 gap-8">
            <?php foreach ($magang as $m): ?>
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 card-hover border-l-4 border-purple-600 dark:border-purple-500 transition-colors">
                <div class="flex flex-wrap items-start justify-between mb-4">
                    <div class="flex items-start space-x-4">
                        <div class="bg-purple-100 dark:bg-purple-900/30 p-4 rounded-lg transition-colors">
                            <i class="fas fa-laptop-code text-purple-600 dark:text-purple-400 text-3xl transition-colors"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 dark:text-white transition-colors"><?= esc($m['posisi']) ?></h3>
                            <p class="text-purple-600 dark:text-purple-400 font-semibold text-lg mb-2 transition-colors">
                                <i class="fas fa-building mr-2"></i>
                                <?= esc($m['perusahaan']) ?>
                            </p>
                            <p class="text-gray-600 dark:text-gray-400 transition-colors">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                <?= esc($m['lokasi']) ?>
                            </p>
                        </div>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300 px-4 py-2 rounded-full font-semibold mt-4 md:mt-0 transition-colors">
                        <i class="fas fa-calendar mr-2"></i>
                        <?= esc($m['bulan_mulai']) ?> <?= esc($m['tahun_mulai']) ?> - <?= esc($m['bulan_selesai']) ?> <?= esc($m['tahun_selesai']) ?>
                    </div>
                </div>
                
                <div class="space-y-3 text-gray-700 dark:text-gray-300 transition-colors">
                    <?php if (!empty($m['deskripsi'])): ?>
                    <?php $deskripsi = $magangModel->parseArray($m['deskripsi']); ?>
                    <div>
                        <p class="font-semibold mb-2 dark:text-white transition-colors">Deskripsi Pekerjaan:</p>
                        <ul class="list-disc list-inside space-y-1 ml-4">
                            <?php foreach ($deskripsi as $d): ?>
                            <li><?= esc($d) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($m['teknologi'])): ?>
                    <?php $teknologi = $magangModel->parseArray($m['teknologi']); ?>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <?php foreach ($teknologi as $tek): ?>
                        <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 px-3 py-1 rounded-full text-sm transition-colors"><?= esc($tek) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Organization Section -->
<?php if (!empty($organisasi)): ?>
<section class="py-16 bg-gray-100 dark:bg-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4 transition-colors">
                <i class="fas fa-users text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Pengalaman Organisasi
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($organisasi as $org): ?>
            <div class="bg-white dark:bg-slate-700 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-6 card-hover transition-colors">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-100 dark:bg-purple-900/30 p-3 rounded-lg mr-4 transition-colors">
                        <i class="fas <?= esc($org['icon']) ?> text-purple-600 dark:text-purple-400 text-2xl transition-colors"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white transition-colors"><?= esc($org['posisi']) ?></h3>
                        <p class="text-purple-600 dark:text-purple-400 font-semibold transition-colors"><?= esc($org['nama_organisasi']) ?></p>
                    </div>
                </div>
                <p class="text-gray-600 dark:text-gray-400 mb-3 transition-colors">
                    <i class="fas fa-calendar mr-2"></i>
                    <strong>Periode:</strong> <?= esc($org['periode']) ?>
                </p>
                <p class="text-gray-700 dark:text-gray-300 mb-3 transition-colors">
                    <?= esc($org['deskripsi']) ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Projects Section -->
<?php if (!empty($proyek)): ?>
<section class="py-16 bg-white dark:bg-slate-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4 transition-colors">
                <i class="fas fa-project-diagram text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Proyek yang Pernah Dikerjakan
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php foreach ($proyek as $p): ?>
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 overflow-hidden card-hover transition-colors">
                <div class="gradient-bg h-3"></div>
                <div class="p-8">
                    <div class="flex items-center mb-4">
                        <div class="bg-purple-100 dark:bg-purple-900/30 p-3 rounded-lg mr-4 transition-colors">
                            <i class="fas <?= esc($p['icon']) ?> text-purple-600 dark:text-purple-400 text-2xl transition-colors"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white transition-colors"><?= esc($p['nama_proyek']) ?></h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm transition-colors"><?= esc($p['jenis']) ?> (<?= esc($p['tahun']) ?>)</p>
                        </div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 mb-4 transition-colors">
                        <?= esc($p['deskripsi']) ?>
                    </p>
                    
                    <?php if (!empty($p['teknologi'])): ?>
                    <?php $teknologi = $proyekModel->parseArray($p['teknologi']); ?>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <?php foreach ($teknologi as $tek): ?>
                        <span class="bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 px-3 py-1 rounded-full text-sm transition-colors"><?= esc($tek) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($p['highlight'])): ?>
                    <div class="flex items-center text-purple-600 dark:text-purple-400 font-semibold transition-colors">
                        <i class="fas fa-star mr-2"></i>
                        <span><?= esc($p['highlight']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $this->include('layout/footer') ?>
