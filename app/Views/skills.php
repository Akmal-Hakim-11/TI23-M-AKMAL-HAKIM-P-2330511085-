<?= $this->include('layout/header') ?>

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <i class="fas fa-code text-6xl mb-4 drop-shadow-lg"></i>
        <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-lg">Keahlian & Skills</h1>
        <p class="text-xl text-white">
            Teknologi, bahasa pemrograman, dan tools yang dikuasai
        </p>
    </div>
</section>

<!-- Technical Skills Section -->
<section class="py-16 bg-white dark:bg-slate-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4 transition-colors">
                <i class="fas fa-laptop-code text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Technical Skills
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <!-- Programming Languages -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center transition-colors">
                <i class="fas fa-code text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Bahasa Pemrograman
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($bahasa_pemrograman as $bp): ?>
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg dark:shadow-2xl dark:shadow-purple-500/10 p-6 card-hover stagger-item transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <i class="<?= esc($bp['icon']) ?> <?= esc($bp['warna']) ?> text-4xl mr-4"></i>
                            <div>
                                <h4 class="text-xl font-bold text-gray-800 dark:text-white transition-colors"><?= esc($bp['nama']) ?></h4>
                                <p class="text-gray-600 dark:text-gray-400 text-sm transition-colors"><?= esc($bp['level']) ?></p>
                            </div>
                        </div>
                        <span class="text-purple-600 dark:text-purple-400 font-bold text-2xl transition-colors"><?= esc($bp['persentase']) ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-3 progress-bar transition-colors">
                        <div class="bg-gradient-to-r from-purple-600 to-purple-400 h-3 rounded-full" style="width: <?= esc($bp['persentase']) ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Frameworks & Libraries -->
<section class="py-16 bg-gray-100 dark:bg-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4 transition-colors">
                <i class="fas fa-layer-group text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Frameworks & Libraries
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <?php foreach ($frameworks as $fw): ?>
            <div class="bg-white dark:bg-slate-700 rounded-xl shadow-lg dark:shadow-2xl dark:shadow-purple-500/10 p-6 text-center card-hover skill-badge transition-colors">
                <i class="<?= esc($fw['icon']) ?> <?= esc($fw['warna']) ?> dark:brightness-125 text-5xl mb-3 transition-all"></i>
                <h4 class="font-bold text-gray-800 dark:text-white transition-colors"><?= esc($fw['nama']) ?></h4>
                <p class="text-gray-600 dark:text-gray-400 text-sm transition-colors"><?= esc($fw['level']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Database & Tools -->
<section class="py-16 bg-white dark:bg-slate-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Database -->
            <div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center transition-colors">
                    <i class="fas fa-database text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                    Database
                </h3>
                <div class="space-y-4">
                    <?php foreach ($databases as $db): ?>
                    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg dark:shadow-2xl dark:shadow-purple-500/10 p-6 card-hover transition-colors">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <i class="<?= esc($db['icon']) ?> <?= esc($db['warna']) ?> dark:brightness-125 text-3xl mr-4 transition-all"></i>
                                <h4 class="text-lg font-bold text-gray-800 dark:text-white transition-colors"><?= esc($db['nama']) ?></h4>
                            </div>
                            <span class="text-purple-600 dark:text-purple-400 font-bold transition-colors"><?= esc($db['persentase']) ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-2 progress-bar transition-colors">
                            <div class="bg-gradient-to-r from-purple-600 to-purple-400 h-2 rounded-full" style="width: <?= esc($db['persentase']) ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Tools & Others -->
            <div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center transition-colors">
                    <i class="fas fa-tools text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                    Tools & DevOps
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <?php foreach ($tools as $tool): ?>
                    <div class="bg-white dark:bg-slate-700 rounded-xl shadow-lg dark:shadow-2xl dark:shadow-purple-500/10 p-4 text-center card-hover skill-badge transition-colors">
                        <i class="<?= esc($tool['icon']) ?> text-4xl text-gray-700 dark:text-gray-300 mb-2 transition-colors"></i>
                        <h4 class="font-bold text-gray-800 dark:text-white text-sm transition-colors"><?= esc($tool['nama']) ?></h4>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Soft Skills -->
<section class="py-16 bg-gray-100 dark:bg-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4 transition-colors">
                <i class="fas fa-user-friends text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Soft Skills
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($soft_skills as $ss): ?>
            <div class="bg-white dark:bg-slate-700 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 text-center card-hover transition-colors">
                <div class="bg-purple-100 dark:bg-purple-900/30 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors">
                    <i class="fas <?= esc($ss['icon']) ?> text-purple-600 dark:text-purple-400 text-3xl transition-colors"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2 transition-colors"><?= esc($ss['nama']) ?></h3>
                <p class="text-gray-600 dark:text-gray-300 transition-colors">
                    <?= esc($ss['deskripsi']) ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Languages -->
<section class="py-16 bg-white dark:bg-slate-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-4 transition-colors">
                <i class="fas fa-language text-purple-600 dark:text-purple-400 mr-3 transition-colors"></i>
                Bahasa
            </h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            <?php foreach ($bahasa as $b): ?>
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl dark:shadow-2xl dark:shadow-purple-500/10 p-8 card-hover transition-colors">
                <div class="text-center mb-4">
                    <i class="<?= esc($b['icon_bendera']) ?> <?= esc($b['warna']) ?> dark:brightness-125 text-5xl mb-3 transition-all"></i>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white transition-colors"><?= esc($b['nama']) ?></h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm transition-colors"><?= esc($b['level']) ?></p>
                </div>
                <div class="flex justify-center space-x-1">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="<?= $i <= $b['bintang'] ? 'fas' : 'far' ?> fa-star text-yellow-400 dark:text-yellow-300 text-xl transition-colors"></i>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->include('layout/footer') ?>
