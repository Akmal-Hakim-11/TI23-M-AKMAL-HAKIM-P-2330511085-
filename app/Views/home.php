<?= $this->include('layout/header') ?>

<!-- Hero Section -->
<section class="gradient-bg text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="text-center md:text-left">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4 animate-fade-in">
                    Halo, Saya <br>
                    <span class="text-yellow-300"><?= esc($profil['nama']) ?></span>
                </h1>
                <p class="text-xl md:text-2xl mb-6 text-gray-100 animate-fade-in fade-in-delay-1">
                    <?= esc($profil['profesi']) ?>
                </p>
                <?php
                    $heroDescription = '';
                    if (!empty($profil['deskripsi_singkat'])) {
                        $heroDescription = trim($profil['deskripsi_singkat']);
                    }
                ?>
                <?php if ($heroDescription !== ''): ?>
                    <p class="text-lg mb-8 text-gray-200 animate-fade-in fade-in-delay-2">
                        <?= esc($heroDescription) ?>
                    </p>
                <?php endif; ?>
                <div class="flex flex-wrap gap-4 justify-center md:justify-start animate-fade-in fade-in-delay-3">
                    <a href="#contact" class="btn-primary bg-white dark:bg-slate-800 text-purple-600 dark:text-purple-400 px-8 py-3 rounded-full font-semibold shadow-lg dark:shadow-purple-500/30 relative z-10 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                        <span class="relative z-10"><i class="fas fa-envelope mr-2"></i>Hubungi Saya</span>
                    </a>
                    <a href="<?= base_url('skills') ?>" class="btn-primary border-2 border-white dark:border-slate-600 text-white dark:text-gray-200 px-8 py-3 rounded-full font-semibold hover:bg-white dark:hover:bg-slate-700 hover:text-purple-600 dark:hover:text-purple-400 relative z-10 transition-colors">
                        <span class="relative z-10"><i class="fas fa-code mr-2"></i>Lihat Skills</span>
                    </a>
                </div>
            </div>
            
            <div class="flex justify-center animate-fade-in fade-in-delay-2">
                <div class="profile-circle w-64 h-64 md:w-80 md:h-80 rounded-full bg-white dark:bg-slate-800 shadow-2xl dark:shadow-purple-500/20 flex items-center justify-center overflow-hidden glow-on-hover transition-colors">
                    <?php if (!empty($profil['foto_profil']) && $profil['foto_profil'] != 'default-avatar.png'): ?>
                        <img src="<?= base_url('uploads/profile/' . esc($profil['foto_profil'])) ?>" 
                             alt="<?= esc($profil['nama']) ?>" 
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <i class="fas fa-user text-9xl text-purple-600 dark:text-purple-400 pulse-animation transition-colors" style="display:none;"></i>
                    <?php else: ?>
                        <i class="fas fa-user text-9xl text-purple-600 dark:text-purple-400 pulse-animation transition-colors"></i>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-16 bg-white dark:bg-slate-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4">
                <i class="fas fa-user-circle text-purple-600 mr-3"></i>
                Tentang Saya
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 md:p-12 card-hover transition-colors duration-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Profil Pribadi</h3>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed mb-6">
                        <?= esc($profil['deskripsi']) ?>
                    </p>
                    <div class="space-y-3">
                        <div class="flex items-center text-gray-700 dark:text-gray-300">
                            <i class="fas fa-calendar-alt text-purple-600 w-6 mr-3"></i>
                            <span><strong>Tanggal Lahir:</strong> <?= date('d F Y', strtotime($profil['tanggal_lahir'])) ?></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-briefcase text-purple-600 w-6 mr-3"></i>
                            <span><strong>Profesi:</strong> <?= esc($profil['profesi']) ?></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-map-marker-alt text-purple-600 w-6 mr-3"></i>
                            <span><strong>Lokasi:</strong> <?= esc($profil['lokasi']) ?></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-flag text-purple-600 w-6 mr-3"></i>
                            <span><strong>Kewarganegaraan:</strong> <?= esc($profil['kewarganegaraan']) ?></span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Informasi Kontak</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-envelope text-purple-600 w-6 mr-3 mt-1"></i>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">Email</p>
                                <a href="mailto:<?= esc($profil['email']) ?>" class="text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 transition-colors">
                                    <?= esc($profil['email']) ?>
                                </a>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-phone text-purple-600 w-6 mr-3 mt-1"></i>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">Telepon</p>
                                <a href="tel:<?= esc($profil['telepon']) ?>" class="text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 transition-colors">
                                    <?= esc($profil['telepon']) ?>
                                </a>
                            </div>
                        </div>
                        
                        <?php if (!empty($profil['linkedin'])): ?>
                        <div class="flex items-start">
                            <i class="fab fa-linkedin text-purple-600 w-6 mr-3 mt-1"></i>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">LinkedIn</p>
                                <a href="<?= esc($profil['linkedin']) ?>" target="_blank" class="text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 transition-colors">
                                    <?= str_replace('https://', '', esc($profil['linkedin'])) ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($profil['github'])): ?>
                        <div class="flex items-start">
                            <i class="fab fa-github text-purple-600 w-6 mr-3 mt-1"></i>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">GitHub</p>
                                <a href="<?= esc($profil['github']) ?>" target="_blank" class="text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 transition-colors">
                                    <?= str_replace('https://', '', esc($profil['github'])) ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($profil['instagram'])): ?>
                        <div class="flex items-start">
                            <i class="fab fa-instagram text-purple-600 w-6 mr-3 mt-1"></i>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white">Instagram</p>
                                <a href="<?= esc($profil['instagram']) ?>" target="_blank" class="text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 transition-colors">
                                    <?= str_replace('https://instagram.com/', '@', esc($profil['instagram'])) ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats Section -->
<section class="py-16 bg-gray-100 dark:bg-slate-800 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($statistik as $stat): ?>
            <div class="bg-white dark:bg-slate-700 rounded-xl shadow-lg dark:shadow-2xl dark:shadow-purple-500/10 p-6 text-center card-hover stagger-item border-t-4 border-purple-600 transition-colors duration-300">
                <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-purple-400 mb-2"><?= esc($stat['nilai']) ?></div>
                <p class="text-gray-600 dark:text-gray-300 font-medium"><?= esc($stat['label']) ?></p>
                <i class="<?= esc($stat['icon']) ?> text-purple-600 text-2xl mt-3"></i>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Quick Links Section -->
<section class="py-16 bg-white dark:bg-slate-900 transition-colors duration-300" id="contact">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4">
                Jelajahi Lebih Lanjut
            </h2>
            <p class="text-gray-600 dark:text-gray-300 text-lg">
                Klik salah satu kategori di bawah untuk melihat informasi lebih detail
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="<?= base_url('pendidikan') ?>" class="group stagger-item">
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 card-hover border-t-4 border-purple-600 relative overflow-hidden transition-colors duration-300">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-purple-100 dark:bg-purple-900/20 rounded-full -mr-16 -mt-16 opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="text-5xl text-purple-600 mb-4 group-hover:scale-110 transition-transform duration-300 relative z-10">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-3 relative z-10">Riwayat Pendidikan</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4 relative z-10">
                        Lihat perjalanan pendidikan formal dari SD hingga Perguruan Tinggi
                    </p>
                    <span class="text-purple-600 font-semibold group-hover:translate-x-2 inline-block transition-transform relative z-10">
                        Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                    </span>
                </div>
            </a>
            
            <a href="<?= base_url('pengalaman') ?>" class="group stagger-item">
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 card-hover border-t-4 border-purple-600 relative overflow-hidden transition-colors duration-300">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-purple-100 dark:bg-purple-900/20 rounded-full -mr-16 -mt-16 opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="text-5xl text-purple-600 mb-4 group-hover:scale-110 transition-transform duration-300 relative z-10">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-3 relative z-10">Pengalaman</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4 relative z-10">
                        Pengalaman kerja, organisasi, magang, dan proyek yang pernah dikerjakan
                    </p>
                    <span class="text-purple-600 font-semibold group-hover:translate-x-2 inline-block transition-transform relative z-10">
                        Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                    </span>
                </div>
            </a>
            
            <a href="<?= base_url('skills') ?>" class="group stagger-item">
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 card-hover border-t-4 border-purple-600 relative overflow-hidden transition-colors duration-300">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-purple-100 dark:bg-purple-900/20 rounded-full -mr-16 -mt-16 opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="text-5xl text-purple-600 mb-4 group-hover:scale-110 transition-transform duration-300 relative z-10">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-3 relative z-10">Keahlian & Skills</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4 relative z-10">
                        Teknologi, bahasa pemrograman, dan tools yang dikuasai
                    </p>
                    <span class="text-purple-600 font-semibold group-hover:translate-x-2 inline-block transition-transform relative z-10">
                        Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                    </span>
                </div>
            </a>
        </div>
    </div>
</section>

<?= $this->include('layout/footer') ?>

