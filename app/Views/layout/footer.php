    </main>
    
    <!-- Scroll to Top Button -->
    <button id="scrollToTop" class="fixed bottom-8 right-8 bg-gradient-to-r from-purple-600 to-purple-400 text-white p-4 rounded-full shadow-lg opacity-0 invisible transition-all duration-300 hover:scale-110 z-50 glow-on-hover">
        <i class="fas fa-arrow-up text-xl"></i>
    </button>
    
    <!-- Footer -->
    <footer class="gradient-bg text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Tentang</h3>
                    <p class="text-gray-200">
                        Curriculum Vitae pribadi yang menampilkan informasi lengkap mengenai profil, 
                        pendidikan, pengalaman, dan keahlian.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Navigasi Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="<?= base_url('/') ?>" class="text-gray-200 hover:text-white transition">Home</a></li>
                        <li><a href="<?= base_url('pendidikan') ?>" class="text-gray-200 hover:text-white transition">Pendidikan</a></li>
                        <li><a href="<?= base_url('pengalaman') ?>" class="text-gray-200 hover:text-white transition">Pengalaman</a></li>
                        <li><a href="<?= base_url('skills') ?>" class="text-gray-200 hover:text-white transition">Skills</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Hubungi Saya</h3>
                    <div class="space-y-2">
                        <p class="text-gray-200">
                            <i class="fas fa-envelope mr-2"></i> <?= isset($profilFooter) ? esc($profilFooter['email']) : 'email@example.com' ?>
                        </p>
                        <p class="text-gray-200">
                            <i class="fas fa-phone mr-2"></i> <?= isset($profilFooter) ? esc($profilFooter['telepon']) : '+62 xxx xxxx xxxx' ?>
                        </p>
                        <div class="flex space-x-4 mt-4">
                            <a href="#" class="text-gray-200 hover:text-white transition">
                                <i class="fab fa-linkedin text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-200 hover:text-white transition">
                                <i class="fab fa-github text-2xl"></i>
                            </a>
                            <a href="#" class="text-gray-200 hover:text-white transition">
                                <i class="fab fa-instagram text-2xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-purple-400 mt-8 pt-8 text-center">
                <p class="text-gray-200">
                    &copy; <?= date('Y') ?> Curriculum Vitae. Dibuat dengan 
                    <i class="fas fa-heart text-red-400"></i> menggunakan CodeIgniter 4 & Tailwind CSS
                </p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript for Enhanced Interactions -->
    <script>
        // =====================================================
        // DARK MODE FUNCTIONALITY
        // =====================================================
        const initTheme = () => {
            const themeToggle = document.getElementById('theme-toggle');
            const themeToggleMobile = document.getElementById('theme-toggle-mobile');
            const html = document.documentElement;
            const body = document.body;
            
            // Get saved theme atau default light
            const savedTheme = localStorage.getItem('theme') || 'light';
            html.setAttribute('data-theme', savedTheme);
            
            // Set dark class untuk Tailwind
            if (savedTheme === 'dark') {
                html.classList.add('dark');
            } else {
                html.classList.remove('dark');
            }
            
            // Update icon based on current theme
            const updateIcons = (theme) => {
                const icons = document.querySelectorAll('.theme-toggle-icon');
                icons.forEach(icon => {
                    if (theme === 'dark') {
                        icon.classList.remove('fa-sun');
                        icon.classList.add('fa-moon');
                    } else {
                        icon.classList.remove('fa-moon');
                        icon.classList.add('fa-sun');
                    }
                });
            };
            
            updateIcons(savedTheme);
            
            // Toggle theme function
            const toggleTheme = () => {
                const currentTheme = html.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                
                // Add transition class
                body.classList.add('theme-transition');
                
                // Change theme
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateIcons(newTheme);
                
                // Toggle Tailwind dark class
                if (newTheme === 'dark') {
                    html.classList.add('dark');
                } else {
                    html.classList.remove('dark');
                }
                
                // Remove transition class after animation
                setTimeout(() => {
                    body.classList.remove('theme-transition');
                }, 300);
            };
            
            // Event listeners
            if (themeToggle) {
                themeToggle.addEventListener('click', toggleTheme);
            }
            if (themeToggleMobile) {
                themeToggleMobile.addEventListener('click', toggleTheme);
            }
        };
        
        // Initialize theme on page load
        initTheme();
        
        // =====================================================
        // MOBILE MENU
        // =====================================================
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                const icon = mobileMenuButton.querySelector('i');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });
        }
        
        // Smooth Scroll for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
        
        // Scroll to Top Button
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.remove('opacity-0', 'invisible');
                scrollToTopBtn.classList.add('opacity-100', 'visible');
            } else {
                scrollToTopBtn.classList.remove('opacity-100', 'visible');
                scrollToTopBtn.classList.add('opacity-0', 'invisible');
            }
        });
        
        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Intersection Observer for Fade-in Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const fadeInObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                    fadeInObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observe all elements that should fade in
        document.querySelectorAll('.card-hover, .stagger-item').forEach(element => {
            fadeInObserver.observe(element);
        });
        
        // Progress Bar Animation for Skills Page
        const progressBars = document.querySelectorAll('.progress-bar > div');
        const progressObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    const width = bar.style.width;
                    bar.style.width = '0';
                    setTimeout(() => {
                        bar.style.transition = 'width 1.5s ease-out';
                        bar.style.width = width;
                    }, 100);
                    progressObserver.unobserve(bar);
                }
            });
        }, observerOptions);
        
        progressBars.forEach(bar => {
            progressObserver.observe(bar);
        });
        
        // Add hover sound effect (optional - can be removed)
        document.querySelectorAll('.card-hover, .skill-badge').forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            });
        });
        
        // Navbar Background on Scroll
        const navbar = document.querySelector('nav');
        let lastScroll = 0;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                navbar.classList.add('shadow-2xl');
            } else {
                navbar.classList.remove('shadow-2xl');
            }
            
            lastScroll = currentScroll;
        });
        
        // Typing Animation - DISABLED untuk performa lebih cepat
        // Uncomment jika ingin animasi typing
        /*
        const heroText = document.querySelector('.animate-fade-in h1');
        if (heroText && (window.location.pathname === '/' || window.location.pathname.includes('index'))) {
            const text = heroText.innerHTML;
            heroText.innerHTML = '';
            heroText.style.opacity = '1';
            
            let i = 0;
            const typeWriter = () => {
                if (i < text.length) {
                    heroText.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 50);
                }
            };
            
            setTimeout(typeWriter, 300);
        }
        */
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (mobileMenu && !mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                const icon = mobileMenuButton.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Add loading animation
        window.addEventListener('load', () => {
            document.body.classList.add('loaded');
        });
    </script>
</body>
</html>

