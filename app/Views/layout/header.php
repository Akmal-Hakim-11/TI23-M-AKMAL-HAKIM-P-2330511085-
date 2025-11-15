<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'CV Pribadi') ?></title>
    
    <!-- Preconnect untuk CDN lebih cepat -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Tailwind CSS CDN - Optimized with Dark Mode Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#667eea',
                        secondary: '#764ba2',
                    }
                }
            }
        }
    </script>
    <script>
        // Configure Tailwind untuk dark mode
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome untuk icons - Async loading -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    
    <!-- Google Fonts - Display swap untuk loading cepat -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            scroll-behavior: smooth;
        }
        
        
        /* Gradient Backgrounds */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }
        
        .gradient-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: gradientShift 15s ease infinite;
        }
        
        @keyframes gradientShift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-30px, 30px) rotate(180deg); }
        }
        
        /* Card Animations */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .card-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .card-hover:hover::before {
            left: 100%;
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }
        
        /* Navigation */
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: -5px;
            left: 50%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translateX(-50%);
            border-radius: 10px;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .nav-link:hover {
            transform: translateY(-2px);
        }
        
        /* Skill Badges */
        .skill-badge {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .skill-badge:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            border-color: rgba(102, 126, 234, 0.3);
        }
        
        /* Button Animations */
        .btn-primary {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        /* Fade In Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .fade-in-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .fade-in-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .fade-in-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .fade-in-delay-4 { animation-delay: 0.4s; opacity: 0; }
        
        /* Progress Bar Animation */
        .progress-bar {
            position: relative;
            overflow: hidden;
        }
        
        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            to { left: 100%; }
        }
        
        /* Pulse Animation */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }
        
        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Glassmorphism Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Timeline Line Animation */
        .timeline-line {
            position: relative;
        }
        
        .timeline-line::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 0;
            background: linear-gradient(180deg, #667eea, #764ba2);
            animation: lineGrow 1s ease-out forwards;
        }
        
        @keyframes lineGrow {
            to { height: 100%; }
        }
        
        /* Responsive Image Circle */
        .profile-circle {
            position: relative;
            transition: all 0.5s ease;
        }
        
        .profile-circle:hover {
            transform: scale(1.05) rotate(5deg);
        }
        
        .profile-circle::after {
            content: '';
            position: absolute;
            inset: -10px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
            filter: blur(20px);
        }
        
        .profile-circle:hover::after {
            opacity: 0.5;
        }
        
        /* Loading Animation */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2, #667eea);
        }
        
        /* Responsive Typography */
        @media (max-width: 768px) {
            .responsive-text-xl { font-size: 1.5rem; }
            .responsive-text-2xl { font-size: 1.75rem; }
            .responsive-text-3xl { font-size: 2rem; }
            .responsive-text-4xl { font-size: 2.5rem; }
        }
        
        /* Stagger Animation */
        .stagger-item {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .stagger-item:nth-child(1) { animation-delay: 0.1s; }
        .stagger-item:nth-child(2) { animation-delay: 0.2s; }
        .stagger-item:nth-child(3) { animation-delay: 0.3s; }
        .stagger-item:nth-child(4) { animation-delay: 0.4s; }
        .stagger-item:nth-child(5) { animation-delay: 0.5s; }
        .stagger-item:nth-child(6) { animation-delay: 0.6s; }
        
        /* Hover Glow Effect */
        .glow-on-hover {
            transition: all 0.3s ease;
        }
        
        .glow-on-hover:hover {
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.6),
                        0 0 40px rgba(102, 126, 234, 0.4),
                        0 0 60px rgba(102, 126, 234, 0.2);
        }
        
        /* Dark Mode Toggle Button */
        .theme-toggle {
            position: relative;
            width: 60px;
            height: 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
        }
        
        [data-theme="dark"] .theme-toggle {
            background: linear-gradient(135deg, #1e293b, #0f172a);
        }
        
        .theme-toggle-slider {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 50%;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        [data-theme="dark"] .theme-toggle-slider {
            transform: translateX(30px);
            background: #f1f5f9;
        }
        
        .theme-toggle-icon {
            font-size: 12px;
            color: #f59e0b;
            transition: all 0.3s ease;
        }
        
        [data-theme="dark"] .theme-toggle-icon {
            color: #fbbf24;
        }
        
        /* Dark Mode Specific Styles */
        [data-theme="dark"] .shadow-lg,
        [data-theme="dark"] .shadow-xl,
        [data-theme="dark"] .shadow-2xl {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        
        [data-theme="dark"] input,
        [data-theme="dark"] select,
        [data-theme="dark"] textarea {
            background-color: var(--bg-card);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        
        /* Smooth page transition for theme change */
        body.theme-transition,
        body.theme-transition *,
        body.theme-transition *::before,
        body.theme-transition *::after {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important;
        }
        
        /* Theme toggle hover effect */
        .theme-toggle:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.5);
        }
        
        .theme-toggle:active {
            transform: scale(0.95);
        }
        
        /* =============================================== */
        /* DARK MODE TEXT FIXES - HIGH CONTRAST */
        /* =============================================== */
        
        /* Force text visibility in dark mode */
        html.dark body,
        html.dark .text-gray-800,
        html.dark .text-gray-700 {
            color: #f1f5f9 !important;
        }
        
        html.dark .text-gray-600 {
            color: #e2e8f0 !important;
        }
        
        html.dark h1,
        html.dark h2,
        html.dark h3,
        html.dark h4,
        html.dark h5,
        html.dark h6 {
            color: #ffffff !important;
        }
        
        html.dark p {
            color: #e2e8f0 !important;
        }
        
        html.dark strong {
            color: #ffffff !important;
        }
        
        html.dark .text-purple-600 {
            color: #c4b5fd !important;
        }
        
        html.dark .text-purple-700 {
            color: #ddd6fe !important;
        }
        
        html.dark .text-purple-800 {
            color: #e9d5ff !important;
        }
        
        html.dark .text-blue-700 {
            color: #93c5fd !important;
        }
        
        html.dark .text-green-800 {
            color: #bbf7d0 !important;
        }
        
        /* Dark mode backgrounds - FORCE */
        html.dark .bg-white {
            background-color: #1e293b !important;
        }
        
        html.dark .bg-gray-50 {
            background-color: #0f172a !important;
        }
        
        html.dark .bg-gray-100 {
            background-color: #1e293b !important;
        }
        
        html.dark .bg-purple-50 {
            background-color: rgba(139, 92, 246, 0.15) !important;
        }
        
        html.dark .bg-purple-100 {
            background-color: rgba(139, 92, 246, 0.2) !important;
        }
        
        html.dark .bg-blue-100 {
            background-color: rgba(59, 130, 246, 0.2) !important;
        }
        
        html.dark .bg-green-100 {
            background-color: rgba(34, 197, 94, 0.2) !important;
        }
        
        /* Navigation dark mode */
        html.dark nav {
            background-color: #1e293b !important;
        }
        
        html.dark #mobile-menu {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        
        /* Cards dark mode */
        html.dark .card-hover,
        html.dark .skill-badge {
            background-color: #1e293b !important;
            border-color: #334155;
        }
        
        /* Profile circle dark */
        html.dark .profile-circle {
            background-color: #1e293b !important;
        }
        
        /* Progress bar track dark */
        html.dark .bg-gray-200 {
            background-color: #334155 !important;
        }
        
        /* Shadow enhancement */
        html.dark .shadow-lg,
        html.dark .shadow-xl,
        html.dark .shadow-2xl {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 20px rgba(139, 92, 246, 0.1) !important;
        }
        
        /* Border dark */
        html.dark .border-purple-300,
        html.dark .border-purple-600,
        html.dark .border-t-4 {
            border-color: #a78bfa !important;
        }
        
        /* Links dark mode */
        html.dark a:not(.btn-primary):not(.nav-link) {
            color: #c4b5fd !important;
        }
        
        html.dark a:not(.btn-primary):not(.nav-link):hover {
            color: #ddd6fe !important;
        }
    </style>
    
    <!-- Prevent Flash of Unstyled Content (FOUC) -->
    <script>
        // Load theme sebelum page render untuk hindari flash
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            // Tambahkan class 'dark' ke html untuk Tailwind dark mode
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="bg-gray-50 dark:bg-slate-900">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-slate-800 shadow-lg sticky top-0 z-50 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="<?= base_url('/') ?>" class="flex items-center space-x-3">
                        <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center text-white font-bold">
                            CV
                        </div>
                        <span class="text-xl font-bold text-gray-800 dark:text-white">Curriculum Vitae</span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?= base_url('/') ?>" class="nav-link text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400 font-medium <?= uri_string() == '' ? 'active' : '' ?>">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="<?= base_url('pendidikan') ?>" class="nav-link text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400 font-medium <?= uri_string() == 'pendidikan' ? 'active' : '' ?>">
                        <i class="fas fa-graduation-cap mr-2"></i>Pendidikan
                    </a>
                    <a href="<?= base_url('pengalaman') ?>" class="nav-link text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400 font-medium <?= uri_string() == 'pengalaman' ? 'active' : '' ?>">
                        <i class="fas fa-briefcase mr-2"></i>Pengalaman
                    </a>
                    <a href="<?= base_url('skills') ?>" class="nav-link text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400 font-medium <?= uri_string() == 'skills' ? 'active' : '' ?>">
                        <i class="fas fa-code mr-2"></i>Skills
                    </a>
                    
                    <!-- Dark Mode Toggle -->
                    <div class="flex items-center">
                        <button id="theme-toggle" class="theme-toggle" aria-label="Toggle Dark Mode">
                            <div class="theme-toggle-slider">
                                <i class="fas fa-sun theme-toggle-icon"></i>
                            </div>
                        </button>
                    </div>
                </div>
                
                <!-- Mobile menu button & Dark Mode Toggle -->
                <div class="md:hidden flex items-center space-x-4">
                    <!-- Mobile Dark Mode Toggle -->
                    <button id="theme-toggle-mobile" class="theme-toggle scale-90" aria-label="Toggle Dark Mode">
                        <div class="theme-toggle-slider">
                            <i class="fas fa-sun theme-toggle-icon"></i>
                        </div>
                    </button>
                    
                    <button id="mobile-menu-button" class="text-gray-700 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400 focus:outline-none transition-colors">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-slate-800 border-t border-gray-200 dark:border-slate-700">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="<?= base_url('/') ?>" class="block px-3 py-2 rounded-md text-gray-700 dark:text-gray-200 hover:bg-purple-50 dark:hover:bg-purple-900/30 hover:text-purple-600 dark:hover:text-purple-400">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="<?= base_url('pendidikan') ?>" class="block px-3 py-2 rounded-md text-gray-700 dark:text-gray-200 hover:bg-purple-50 dark:hover:bg-purple-900/30 hover:text-purple-600 dark:hover:text-purple-400">
                    <i class="fas fa-graduation-cap mr-2"></i>Pendidikan
                </a>
                <a href="<?= base_url('pengalaman') ?>" class="block px-3 py-2 rounded-md text-gray-700 dark:text-gray-200 hover:bg-purple-50 dark:hover:bg-purple-900/30 hover:text-purple-600 dark:hover:text-purple-400">
                    <i class="fas fa-briefcase mr-2"></i>Pengalaman
                </a>
                <a href="<?= base_url('skills') ?>" class="block px-3 py-2 rounded-md text-gray-700 dark:text-gray-200 hover:bg-purple-50 dark:hover:bg-purple-900/30 hover:text-purple-600 dark:hover:text-purple-400">
                    <i class="fas fa-code mr-2"></i>Skills
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="min-h-screen">

