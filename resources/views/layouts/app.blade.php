<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lung Hero Kids - Pahlawan Paru-Paru</title>
    
    <!-- Bootstrap 5 Responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f5e9 100%);
            color: #333;
            min-height: 100vh;
        }
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 12px 0;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        /* LOGO WEB LEBIH BESAR */
        .navbar-brand img {
            height: 55px;
            width: auto;
            filter: drop-shadow(0 2px 5px rgba(0,0,0,0.2));
        }
        
        .brand-text {
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, #FFE66D, #FF9800);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            transition: all 0.3s;
            border-radius: 25px;
            padding: 8px 16px;
            margin: 0 2px;
        }
        
        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .navbar-nav .btn-warning {
            background: linear-gradient(135deg, #FFE66D, #FF9800);
            border: none;
            color: #333 !important;
            font-weight: 600;
        }
        
        .navbar-nav .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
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
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .social-icon {
            color: white;
            font-size: 1.3rem;
            transition: transform 0.3s;
            display: inline-block;
            margin: 0 8px;
            text-decoration: none;
        }
        
        .social-icon:hover {
            transform: scale(1.2);
            color: #FFE66D;
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        /* Loading Screen */
        #splashScreen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            transition: opacity 0.3s ease;
        }
        
        @keyframes pulse {
            0%,100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        @keyframes loadingMove {
            0% { width: 0%; }
            50% { width: 100%; }
            100% { width: 0%; margin-left: 100%; }
        }
        
        .loading-bar {
            width: 250px;
            height: 5px;
            background: rgba(255,255,255,0.3);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .loading-progress {
            width: 30%;
            height: 100%;
            background: white;
            border-radius: 10px;
            animation: loadingMove 1s infinite;
        }
        
        /* Container Responsive */
        .container {
            max-width: 1200px;
            padding-left: 15px;
            padding-right: 15px;
            margin: 0 auto;
        }
        
        /* Typography */
        h1 { font-size: 2rem; }
        h2 { font-size: 1.5rem; }
        h3 { font-size: 1.2rem; }
        
        /* Animasi Bounce */
        @keyframes bounce {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        .bounce-animation {
            animation: bounce 0.5s ease;
        }
        
        /* Dropdown menu untuk user */
        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            margin-top: 10px;
        }
        
        .dropdown-item {
            border-radius: 10px;
            padding: 8px 20px;
            transition: all 0.3s;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea20, #764ba220);
            transform: translateX(5px);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .navbar-nav .nav-link {
                padding: 6px 12px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 768px) {
            body { font-size: 12px; }
            h1 { font-size: 1.5rem; }
            .navbar-brand img { height: 40px; }
            .brand-text { font-size: 1rem; }
            .social-icon { font-size: 1rem; margin: 0 5px; }
            .container { padding-left: 12px; padding-right: 12px; }
            
            .navbar-nav {
                padding-top: 10px;
            }
            
            .navbar-nav .nav-link {
                text-align: center;
                margin: 5px 0;
            }
            
            .navbar-nav .btn-warning {
                display: inline-block;
                width: auto;
                margin: 5px auto;
            }
        }
        
        @media (max-width: 480px) {
            .social-icon { font-size: 0.9rem; margin: 0 4px; }
            .brand-text { font-size: 0.8rem; }
            .navbar-brand img { height: 35px; }
        }
    </style>
    
    @stack('styles')
</head>
<body>

    <!-- SPLASH SCREEN -->
    <div id="splashScreen">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="splash-logo" style="width: 100px; animation: pulse 1s infinite;"
            onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
        <div class="loading-bar">
            <div class="loading-progress"></div>
        </div>
        <p style="color: white; margin-top: 15px; font-size: 14px;">Loading Lung Hero Kids...</p>
    </div>

    <script>
        // Hilangkan splash screen setelah load (max 1.2 detik)
        setTimeout(function() {
            const splash = document.getElementById('splashScreen');
            if(splash) {
                splash.style.opacity = '0';
                setTimeout(function() {
                    splash.style.display = 'none';
                }, 300);
            }
        }, 1200);
    </script>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <!-- LOGO WEB LEBIH BESAR -->
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Logo"
                    onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <span class="brand-text">LUNG HERO KIDS</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Menu yang selalu tampil untuk semua user -->
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">
                            <i class="fas fa-info-circle"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/education">
                            <i class="fas fa-book"></i> Edukasi
                        </a>
                    </li>
                    
                    @auth
                        @if(Auth::user()->is_admin)
                            <!-- Menu untuk ADMIN/GURU -->
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/dashboard">
                                    <i class="fas fa-chalkboard-user"></i> Dashboard Admin
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/education">
                                    <i class="fas fa-book"></i> Kelola Materi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/quiz">
                                    <i class="fas fa-question-circle"></i> Kelola Quiz
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/badge">
                                    <i class="fas fa-medal"></i> Kelola Reward
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/guru">
                                    <i class="fas fa-chalkboard-user"></i> Panduan Guru
                                </a>
                            </li>
                        @else
                            <!-- Menu untuk SISWA -->
                            <li class="nav-item">
                                <a class="nav-link" href="/student/dashboard">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/student/games">
                                    <i class="fas fa-gamepad"></i> Game
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/student/quiz">
                                    <i class="fas fa-question-circle"></i> Quiz
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/student/reward">
                                    <i class="fas fa-medal"></i> Reward
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/student/leaderboard">
                                    <i class="fas fa-trophy"></i> Leaderboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/student/profile">
                                    <i class="fas fa-user-circle"></i> Profil
                                </a>
                            </li>
                        @endif
                        
                        <!-- Menu Logout untuk semua user yang login -->
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        <!-- Menu untuk user yang BELUM LOGIN - HANYA TOMBOL LOGIN -->
                        <li class="nav-item">
                            <a class="nav-link btn btn-warning text-dark px-3 rounded-pill" href="{{ route('login') }}">
                                <i class="fas fa-user-plus"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="container mt-4 mb-5">
        @yield('content')
    </main>

    <!-- FOOTER - HANYA SOSIAL MEDIA -->
    <footer class="footer">
        <div class="container">
            <!-- Social Media Links only -->
            <div class="row mt-3">
                <div class="col-12 text-center">
                    <a href="https://www.facebook.com/undikaofficial" target="_blank" class="social-icon mx-2" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/d3si_undika/" target="_blank" class="social-icon mx-2" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://www.tiktok.com/@universitasdinamika" target="_blank" class="social-icon mx-2" aria-label="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="https://www.youtube.com/@universitas_dinamika" target="_blank" class="social-icon mx-2" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="mailto:d3mi@dinamika.ac.id" target="_blank" class="social-icon mx-2" aria-label="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="tel:082225555456" target="_blank" class="social-icon mx-2" aria-label="Phone">
                        <i class="fas fa-phone-alt"></i>
                    </a>
                </div>
            </div>
            
            <hr class="bg-light mt-4">
            <div class="text-center">
                <p class="mb-0 small">© 2026 Lung Hero Kids | Web Technology Champions</p>
                <p class="small mt-1">Belajar, Bermain, Menjadi Pahlawan Paru-Paru Sejak Dini</p>
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sound Effects untuk interaksi
        window.playSound = function(type) {
            const sounds = {
                correct: new Audio('https://actions.google.com/sounds/450/dec_bell_chime_down.ogg'),
                wrong: new Audio('https://actions.google.com/sounds/450/down_swoosh_clean.ogg'),
                complete: new Audio('https://actions.google.com/sounds/450/jazz_trumpet_fanfare.ogg'),
                click: new Audio('https://actions.google.com/sounds/450/click_01.ogg')
            };
            if (sounds[type]) {
                sounds[type].play().catch(e => console.log('Sound error:', e));
            }
        };
        
        // Tambahkan sound click ke semua tombol
        document.addEventListener('DOMContentLoaded', function() {
            // Tombol dengan kelas btn atau link yang memiliki href
            document.querySelectorAll('a.btn, button, .nav-link').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    // Jangan trigger sound untuk dropdown toggle
                    if (!btn.classList.contains('dropdown-toggle')) {
                        if(window.playSound) window.playSound('click');
                    }
                });
            });
            
            // Aktifkan tooltip jika ada
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>