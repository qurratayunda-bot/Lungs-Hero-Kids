<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lung Hero Kids - Pahlawan Paru-Paru</title>
    
    <!-- Bootstrap 5 Responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts Lengkap -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Nunito:wght@300;400;500;600;700;800&family=Baloo+2:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Root Variables untuk Light & Dark Mode */
        :root {
            --bg-color: linear-gradient(135deg, #f0f7ff 0%, #e8f5e9 100%);
            --text-color: #333333;
            --card-bg: #ffffff;
            --navbar-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --border-color: #e0e0e0;
            --table-header: #667eea;
            --footer-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --input-bg: #ffffff;
            --alert-bg: #f8f9fa;
            --shadow-color: rgba(0,0,0,0.1);
            --hover-shadow: rgba(0,0,0,0.15);
        }
        
        [data-theme="dark"] {
            --bg-color: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            --text-color: #f0f0f0;
            --card-bg: #1e1e3a;
            --navbar-bg: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            --border-color: #2a2a4a;
            --table-header: #0f3460;
            --footer-bg: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            --input-bg: #2a2a4a;
            --alert-bg: #1a1a3a;
            --shadow-color: rgba(0,0,0,0.3);
            --hover-shadow: rgba(0,0,0,0.4);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
            min-height: 100vh;
            font-size: 14px;
        }
        
        /* Typography */
        h1, h2, h3, h4, .logo-title {
            font-family: 'Nunito', sans-serif;
        }
        
        h1 { font-size: 2rem; }
        h2 { font-size: 1.5rem; }
        h3 { font-size: 1.2rem; }
        
        .game-title, .badge-name, .btn-game {
            font-family: 'Baloo 2', cursive;
        }
        
        /* Navbar Styles */
        .navbar {
            background: var(--navbar-bg);
            box-shadow: 0 4px 20px var(--shadow-color);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
            text-decoration: none;
        }
        
        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9) !important;
            transition: all 0.3s;
            border-radius: 25px;
            padding: 8px 16px;
        }
        
        .navbar-nav .nav-link:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        /* Mobile Menu */
        @media (max-width: 768px) {
            .navbar-nav {
                text-align: center;
                padding: 20px 0;
            }
            .nav-item {
                margin: 5px 0;
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
            .navbar-nav .nav-link {
                display: inline-block;
                width: auto;
            }
            .navbar-collapse {
                background: var(--navbar-bg);
                border-radius: 20px;
                margin-top: 15px;
                padding: 10px;
            }
        }
        
        /* Card Styles */
        .card, .modal-content, .counter-container, .character-card-home {
            border-radius: 20px;
            border: none;
            background: var(--card-bg);
            box-shadow: 0 10px 30px var(--shadow-color);
            transition: transform 0.3s, box-shadow 0.3s;
            color: var(--text-color);
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px var(--hover-shadow);
        }
        
        /* Button Styles */
        .btn {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-lg {
            padding: 8px 20px;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }
        
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            color: white;
        }
        
        .btn-success:hover {
            transform: scale(1.05);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            color: white;
        }
        
        .btn-warning:hover {
            transform: scale(1.05);
        }
        
        .btn-light {
            background: white;
            color: #667eea;
            border: none;
        }
        
        .btn-light:hover {
            transform: scale(1.05);
            background: #f0f0f0;
        }
        
        [data-theme="dark"] .btn-light {
            background: #2a2a4a;
            color: white;
        }
        
        [data-theme="dark"] .btn-light:hover {
            background: #3a3a5a;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            border: none;
            color: white;
        }
        
        .btn-outline-primary {
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        /* Table Styles */
        .table {
            color: var(--text-color);
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table th {
            background: var(--table-header);
            color: white;
            border: none;
            padding: 12px;
        }
        
        .table td {
            border-color: var(--border-color);
            padding: 12px;
        }
        
        /* Form Styles */
        .form-control, .form-select, input, textarea, select {
            background: var(--input-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: var(--input-bg);
            color: var(--text-color);
        }
        
        .form-control::placeholder {
            color: var(--border-color);
        }
        
        /* Alert Styles */
        .alert {
            background: var(--alert-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
            border-radius: 15px;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            border-color: #4CAF50;
            color: #4CAF50;
        }
        
        .alert-danger {
            background: rgba(244, 67, 54, 0.1);
            border-color: #f44336;
            color: #f44336;
        }
        
        .alert-warning {
            background: rgba(255, 152, 0, 0.1);
            border-color: #FF9800;
            color: #FF9800;
        }
        
        .alert-info {
            background: rgba(33, 150, 243, 0.1);
            border-color: #2196F3;
            color: #2196F3;
        }
        
        /* Dark mode alert overrides */
        [data-theme="dark"] .alert-info {
            background: #1a3a5a;
            color: #e0e0e0;
            border-color: #2a4a6a;
        }
        
        [data-theme="dark"] .alert-success {
            background: #1a3a2a;
            color: #e0e0e0;
            border-color: #2a4a3a;
        }
        
        [data-theme="dark"] .alert-warning {
            background: #4a3a1a;
            color: #e0e0e0;
            border-color: #6a5a2a;
        }
        
        [data-theme="dark"] .alert-danger {
            background: #4a1a1a;
            color: #e0e0e0;
            border-color: #6a2a2a;
        }
        
        /* Footer Styles */
        .footer {
            background: var(--footer-bg);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer a {
            color: #FFE66D;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer a:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .footer h5 {
            color: #FFE66D;
            margin-bottom: 20px;
        }
        
        .footer ul {
            padding-left: 0;
        }
        
        .footer li {
            margin-bottom: 8px;
        }
        
        /* Dark Mode Toggle */
        .dark-mode-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%);
            color: white;
            border: none;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 4px 15px var(--shadow-color);
            transition: transform 0.3s;
        }
        
        .dark-mode-toggle:hover {
            transform: scale(1.1);
        }
        
        /* Logo Container */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .logo-title {
            font-size: 1.3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #36C5F0, #4CAF50, #FF9800);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .logo-tagline {
            font-size: 0.7rem;
            color: #FFE66D;
            letter-spacing: 1px;
        }
        
        @media (max-width: 768px) {
            .logo-title { font-size: 1rem; }
            .logo-tagline { font-size: 0.5rem; }
            .dark-mode-toggle { width: 40px; height: 40px; bottom: 15px; right: 15px; }
        }
        
        /* Character Styles */
        .character-name-home, .character-role {
            color: var(--text-color);
        }
        
        /* List Group Styles */
        .list-group-item {
            background: var(--card-bg);
            color: var(--text-color);
            border-color: var(--border-color);
        }
        
        /* Dropdown Styles */
        .dropdown-menu {
            background: var(--card-bg);
            color: var(--text-color);
        }
        
        .dropdown-item {
            color: var(--text-color);
        }
        
        .dropdown-item:hover {
            background: var(--border-color);
        }
        
        /* Text Muted */
        [data-theme="dark"] .text-muted {
            color: #aaa !important;
        }
        
        /* Badge Styles */
        .badge {
            padding: 8px 12px;
            border-radius: 20px;
        }
        
        [data-theme="dark"] .badge.bg-light {
            background: #333 !important;
            color: white !important;
        }
        
        /* Progress Bar */
        .progress {
            background: var(--border-color);
            border-radius: 10px;
        }
        
        [data-theme="dark"] .progress {
            background: #333;
        }
        
        .progress-bar {
            border-radius: 10px;
        }
        
        /* Modal Styles */
        .modal-content {
            background: var(--card-bg);
            color: var(--text-color);
            border-radius: 20px;
        }
        
        .modal-header {
            border-bottom-color: var(--border-color);
        }
        
        .modal-footer {
            border-top-color: var(--border-color);
        }
        
        [data-theme="dark"] .modal-header {
            border-bottom-color: #444;
        }
        
        [data-theme="dark"] .modal-footer {
            border-top-color: #444;
        }
        
        /* Responsive Images */
        img {
            max-width: 100%;
            height: auto;
        }
        
        /* Container Responsive */
        .container {
            max-width: 1200px;
            padding-left: 15px;
            padding-right: 15px;
        }
        
        @media (max-width: 1366px) {
            body { font-size: 13px; }
            .container { max-width: 1100px; }
            h1 { font-size: 1.8rem; }
            h2 { font-size: 1.3rem; }
            .display-4 { font-size: 2rem; }
            .display-5 { font-size: 1.5rem; }
            .btn-lg { padding: 6px 15px; font-size: 0.9rem; }
        }
        
        @media (max-width: 1024px) {
            .container { max-width: 960px; }
        }
        
        @media (max-width: 768px) {
            body { font-size: 12px; }
            .container { max-width: 100%; padding-left: 20px; padding-right: 20px; }
            h1 { font-size: 1.5rem; }
            .display-4 { font-size: 1.5rem; }
            .btn-lg { padding: 5px 12px; font-size: 0.8rem; }
            .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            .modal-dialog { margin: 10px; }
            .modal-content { border-radius: 15px; }
        }
        
        @media (max-width: 480px) {
            body { font-size: 11px; }
            h1 { font-size: 1.3rem; }
            .btn { padding: 6px 15px; font-size: 0.75rem; }
            .footer { padding: 25px 0 15px; }
            .footer h5 { font-size: 1rem; }
            .footer p, .footer li { font-size: 0.75rem; }
        }
        
        @media (max-width: 576px) {
            .container { padding-left: 15px; padding-right: 15px; }
            .row { margin-left: -10px; margin-right: -10px; }
            .col, [class*="col-"] { padding-left: 10px; padding-right: 10px; }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
        
        @keyframes bounce {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .bounce {
            animation: bounce 2s ease-in-out infinite;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-color);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
    </style>
    
    @stack('styles')
</head>
<body>

<!-- Navbar Responsive -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <div class="logo-container">
                <svg width="40" height="40" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50 10 L85 25 L85 50 C85 70 70 85 50 95 C30 85 15 70 15 50 L15 25 Z" fill="#36C5F0" stroke="#4CAF50" stroke-width="2"/>
                    <path d="M35 45 Q30 35 35 30 Q40 25 45 35 Q50 45 50 50 Q50 45 55 35 Q60 25 65 30 Q70 35 65 45 Q60 55 50 60 Q40 55 35 45 Z" fill="white" stroke="#4CAF50" stroke-width="1.5"/>
                    <path d="M35 65 L50 80 L65 65" fill="#FF9800" opacity="0.8"/>
                    <polygon points="50,20 53,27 60,27 54,32 56,39 50,35 44,39 46,32 40,27 47,27" fill="#FFE66D"/>
                    <path d="M42 40 Q50 48 58 40" stroke="white" stroke-width="2" fill="none" stroke-linecap="round"/>
                </svg>
                <div class="logo-text">
                    <span class="logo-title">Lung Hero Kids</span>
                    <span class="logo-tagline">Belajar, Bermain, Menjadi Pahlawan</span>
                </div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/"><i class="fas fa-home"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/about"><i class="fas fa-info-circle"></i> Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="/education"><i class="fas fa-book"></i> Edukasi</a></li>
                <li class="nav-item"><a class="nav-link" href="/games"><i class="fas fa-gamepad"></i> Game</a></li>
                <li class="nav-item"><a class="nav-link" href="/quiz"><i class="fas fa-question-circle"></i> Quiz</a></li>
                <li class="nav-item"><a class="nav-link" href="/badge"><i class="fas fa-medal"></i> Reward</a></li>
                <li class="nav-item"><a class="nav-link" href="/leaderboard"><i class="fas fa-trophy"></i> Leaderboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/parents"><i class="fas fa-users"></i> Orang Tua</a></li>
                @auth
                    @if(Auth::user()->email == 'admin@lunghero.com')
                    <li class="nav-item"><a class="nav-link text-warning" href="/admin/dashboard"><i class="fas fa-crown"></i> 👨‍⚕️ Admin</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="/profile"><i class="fas fa-user-circle"></i> {{ Auth::user()->name }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <li class="nav-item"><a class="nav-link btn btn-warning text-dark px-3 rounded-pill" href="/login"><i class="fas fa-user-plus"></i> Login</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container mt-4 mb-5">
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-lungs"></i> Lung Hero Kids</h5>
                <p>Belajar kesehatan paru-paru sambil bermain game seru! Jadilah Pahlawan Paru-Paru sejati!</p>
                <div class="mt-3">
                    <a href="https://www.facebook.com/undikaofficial" class="text-white me-2" target="_blank"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="https://www.instagram.com/d3si_undika/" class="text-white me-2" target="_blank"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="https://www.tiktok.com/@universitasdinamika" class="text-white me-2" target="_blank"><i class="fab fa-tiktok fa-lg"></i></a>
                    <a href="https://www.youtube.com/@universitas_dinamika" class="text-white" target="_blank"><i class="fab fa-youtube fa-lg"></i></a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-link"></i> Link Penting</h5>
                <ul class="list-unstyled">
                    <li><a href="/games">🎮 Mini Games</a></li>
                    <li><a href="/education">📚 Materi Edukasi</a></li>
                    <li><a href="/quiz">📝 Quiz Seru</a></li>
                    <li><a href="/parents">👨‍👩‍👧 Untuk Orang Tua</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-envelope"></i> Kontak Kami</h5>
                <p><i class="fas fa-envelope"></i> <a href="mailto:d3mi@dinamika.ac.id">d3mi@dinamika.ac.id</a></p>
                <p><i class="fas fa-phone"></i> <a href="tel:082225555456">0822-2555-5456</a></p>
                <div class="mt-3">
                    <span class="badge bg-warning text-dark">✨ #SehatBersamaHero ✨</span>
                </div>
            </div>
        </div>
        <hr class="bg-light">
        <div class="text-center">
            <p class="mb-0">🌟 "Bersama Lung Hero Kids, Jaga Paru-Parumu Seperti Pahlawan!" 🌟</p>
            <p class="mb-0 mt-2">© 2026 Lung Hero Kids | Web Technology Champions</p>
        </div>
    </div>
</footer>

<!-- Dark Mode Toggle Button -->
<button class="dark-mode-toggle" id="darkModeToggle">
    <i class="fas fa-moon"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Sound effects for games
    function playSound(type) {
        const sounds = {
            correct: new Audio('https://www.soundjay.com/misc/sounds/bell-ringing-05.mp3'),
            wrong: new Audio('https://www.soundjay.com/misc/sounds/fail-buzzer-01.mp3'),
            complete: new Audio('https://www.soundjay.com/misc/sounds/applause-01.mp3')
        };
        if(sounds[type]) {
            sounds[type].play().catch(e => console.log('Sound error:', e));
        }
    }
    
    // Make playSound available globally
    window.playSound = playSound;
    
    // Dark Mode dengan localStorage
    const darkModeToggle = document.getElementById('darkModeToggle');
    
    // Cek preferensi dark mode dari localStorage atau system preference
    if(localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        if(darkModeToggle) darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    } else if(localStorage.getItem('theme') === 'light') {
        document.documentElement.removeAttribute('data-theme');
        if(darkModeToggle) darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    } else if(window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.setAttribute('data-theme', 'dark');
        if(darkModeToggle) darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        localStorage.setItem('theme', 'dark');
    }
    
    if(darkModeToggle) {
        darkModeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            if(currentTheme === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            }
        });
    }
    
    // Add click effect to buttons
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btn, .dark-mode-toggle, .navbar-brand').forEach(btn => {
            btn.addEventListener('click', function() {
                this.classList.add('bounce-animation');
                setTimeout(() => this.classList.remove('bounce-animation'), 300);
            });
        });
    });
    
    // Simple bounce animation style
    const style = document.createElement('style');
    style.textContent = `
        .bounce-animation {
            animation: btnBounce 0.3s ease;
        }
        @keyframes btnBounce {
            0%,100% { transform: scale(1); }
            50% { transform: scale(0.95); }
        }
    `;
    document.head.appendChild(style);
</script>

@stack('scripts')
</body>
</html>