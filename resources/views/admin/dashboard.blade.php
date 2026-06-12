@extends('layouts.app')

@section('content')
<style>
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card-admin {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .stat-card-admin:hover {
        transform: translateY(-5px);
    }
    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: #667eea;
    }
    .stat-label {
        color: #666;
        margin-top: 5px;
    }
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .menu-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        color: white;
        cursor: pointer;
        transition: transform 0.3s;
    }
    .menu-card:hover {
        transform: translateY(-5px);
    }
    .menu-icon {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    .menu-title {
        font-size: 1.2rem;
        font-weight: bold;
    }
    .menu-card small {
        font-size: 0.8rem;
        opacity: 0.9;
    }
    .welcome-text {
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 30px;
        text-align: center;
    }
    .welcome-text h2 {
        color: #667eea;
        margin-bottom: 10px;
    }
    .welcome-text p {
        color: #666;
        margin-bottom: 0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-stats {
            gap: 15px;
        }
        .stat-card-admin {
            padding: 15px;
        }
        .stat-number {
            font-size: 1.5rem;
        }
        .menu-grid {
            gap: 15px;
        }
        .menu-card {
            padding: 20px;
        }
        .menu-icon {
            font-size: 2rem;
        }
        .menu-title {
            font-size: 1rem;
        }
        .welcome-text {
            padding: 15px;
        }
        .welcome-text h2 {
            font-size: 1.3rem;
        }
    }
    
    @media (max-width: 480px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, 1fr);
        }
        .stat-card-admin {
            padding: 12px;
        }
        .stat-number {
            font-size: 1.2rem;
        }
        .stat-label {
            font-size: 0.7rem;
        }
        .menu-card {
            padding: 15px;
        }
        .menu-icon {
            font-size: 1.8rem;
        }
        .menu-title {
            font-size: 0.9rem;
        }
        .welcome-text h2 {
            font-size: 1.1rem;
        }
    }
</style>

<div class="container">
    <!-- Welcome Section -->
    <div class="welcome-text">
        <h2>👋 Selamat Datang, {{ Auth::user()->student_name ?? Auth::user()->name }}!</h2>
        <p>Selamat datang di Dashboard Admin Lung Hero Kids. Kelola materi edukasi, quiz, dan reward di sini.</p>
    </div>
    
    <!-- Statistics Section -->
    <div class="dashboard-stats">
        <div class="stat-card-admin">
            <div class="stat-number">{{ \App\Models\User::where('is_admin', false)->count() }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
        <div class="stat-card-admin">
            <div class="stat-number">{{ \App\Models\Education::count() }}</div>
            <div class="stat-label">Materi Edukasi</div>
        </div>
        <div class="stat-card-admin">
            <div class="stat-number">{{ \App\Models\Quiz::count() }}</div>
            <div class="stat-label">Soal Quiz</div>
        </div>
        <div class="stat-card-admin">
            <div class="stat-number">{{ \App\Models\Badge::count() }}</div>
            <div class="stat-label">Reward Badge</div>
        </div>
    </div>
    
    <!-- Menu Grid Section -->
    <div class="menu-grid">
        <div class="menu-card" onclick="location.href='{{ url('/admin/education') }}'">
            <div class="menu-icon">📚</div>
            <div class="menu-title">Kelola Materi Edukasi</div>
            <small>Tambah, edit, hapus materi</small>
        </div>
        <div class="menu-card" onclick="location.href='{{ url('/admin/quiz') }}'">
            <div class="menu-icon">📝</div>
            <div class="menu-title">Kelola Quiz</div>
            <small>Tambah, edit, hapus soal quiz</small>
        </div>
        <div class="menu-card" onclick="location.href='{{ url('/admin/badge') }}'">
            <div class="menu-icon">🏅</div>
            <div class="menu-title">Kelola Reward</div>
            <small>Tambah, edit, hapus badge</small>
        </div>
        <div class="menu-card" onclick="location.href='{{ url('/guru') }}'">
            <div class="menu-icon">👨‍🏫</div>
            <div class="menu-title">Panduan Guru</div>
            <small>Tips mengajar kesehatan</small>
        </div>
    </div>
    
    <!-- Recent Activity Section (Opsional) -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Statistik Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 border rounded">
                                <i class="fas fa-users fa-2x text-primary"></i>
                                <h4 class="mt-2">{{ \App\Models\User::count() }}</h4>
                                <p class="text-muted mb-0">Total Pengguna</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 border rounded">
                                <i class="fas fa-star fa-2x text-warning"></i>
                                <h4 class="mt-2">{{ \App\Models\UserBadge::count() }}</h4>
                                <p class="text-muted mb-0">Badge Diberikan</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 border rounded">
                                <i class="fas fa-gamepad fa-2x text-success"></i>
                                <h4 class="mt-2">{{ \App\Models\SymptomGame::count() }}</h4>
                                <p class="text-muted mb-0">Soal Game</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="p-3 border rounded">
                                <i class="fas fa-trophy fa-2x text-danger"></i>
                                <h4 class="mt-2">{{ \App\Models\UserScore::sum('total_score') }}</h4>
                                <p class="text-muted mb-0">Total Poin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Animasi fade in untuk card
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.stat-card-admin, .menu-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `opacity 0.5s ease, transform 0.5s ease`;
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
        
        // Efek suara saat menu diklik
        const menuCards = document.querySelectorAll('.menu-card');
        menuCards.forEach(card => {
            card.addEventListener('click', function() {
                if(window.playSound) {
                    window.playSound('click');
                }
            });
        });
    });
</script>
@endsection