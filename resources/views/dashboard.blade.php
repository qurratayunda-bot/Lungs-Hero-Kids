@extends('layouts.app')

@section('content')
<style>
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
        animation: fadeInUp 0.6s ease;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .welcome-card h2 {
        font-size: 1.8rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .welcome-card p {
        font-size: 1rem;
        opacity: 0.95;
    }
    
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        transition: transform 0.3s;
        animation: fadeInUp 0.6s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-image {
        width: 55px;
        height: 55px;
        object-fit: contain;
        margin-bottom: 12px;
    }
    
    .stat-card h3 {
        font-size: 1.8rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .stat-card p {
        color: #666;
        margin-bottom: 0;
    }
    
    .card {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        animation: fadeInUp 0.6s ease;
    }
    
    .card-header {
        padding: 15px 20px;
    }
    
    .card-header h5 {
        margin: 0;
        font-weight: bold;
    }
    
    .recommend-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 25px;
        border-radius: 30px;
        font-weight: bold;
        transition: all 0.3s;
    }
    
    .recommend-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .recommend-btn img {
        width: 22px;
        height: 22px;
        object-fit: contain;
    }
    
    .activity-list {
        max-height: 300px;
        overflow-y: auto;
    }
    
    .activity-item {
        padding: 12px 15px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background 0.3s;
    }
    
    .activity-item:hover {
        background: #f5f5f5;
    }
    
    .activity-text {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .activity-time {
        font-size: 0.75rem;
        color: #999;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .welcome-card {
            padding: 20px;
        }
        .welcome-card h2 {
            font-size: 1.3rem;
        }
        .welcome-card p {
            font-size: 0.85rem;
        }
        .stat-card {
            padding: 15px;
        }
        .stat-image {
            width: 40px;
            height: 40px;
        }
        .stat-card h3 {
            font-size: 1.3rem;
        }
        .recommend-btn {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
        .recommend-btn img {
            width: 18px;
            height: 18px;
        }
        .activity-item {
            padding: 10px 12px;
            font-size: 0.85rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }
        .activity-time {
            font-size: 0.7rem;
        }
    }
    
    @media (max-width: 480px) {
        .stat-card h3 {
            font-size: 1.1rem;
        }
        .recommend-btn {
            display: block;
            width: 100%;
            text-align: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        .card-header h5 {
            font-size: 1rem;
        }
    }
</style>

<div class="welcome-card">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>Halo, {{ Auth::user()->name }}!</h2>
            <p>Selamat datang di Lung Hero Kids! Ayo jadi Pahlawan Paru-Paru!</p>
            <div class="mt-3">
                <a href="/education" class="btn btn-light me-2">
                    <img src="{{ asset('images/edukasi.png') }}" style="width: 20px;" 
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'"> 
                    Mulai Belajar
                </a>
                <a href="/games" class="btn btn-warning">
                    <i class="fas fa-play"></i> Main Game
                </a>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <img src="{{ asset('images/pulmo.png') }}" style="width: 120px;" 
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    @php
        use App\Models\UserScore;
        use App\Models\UserBadge;
        use App\Models\Quiz;
        
        $score = UserScore::where('user_id', Auth::id())->first();
        $badgeCount = UserBadge::where('user_id', Auth::id())->count();
        $totalBadges = \App\Models\Badge::count();
        $quizCompleted = $score->quiz_completed ?? 0;
        $totalQuizzes = Quiz::count();
    @endphp
    
    <div class="col-md-4">
        <div class="stat-card">
            <img src="{{ asset('images/poin.png') }}" class="stat-image" alt="Total Poin"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h3 class="text-primary">{{ number_format($score->total_score ?? 0) }}</h3>
            <p>Total Poin</p>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar bg-success" style="width: {{ min(($score->total_score ?? 0) / 100, 100) }}%"></div>
            </div>
            <small class="text-muted">Level {{ floor(($score->total_score ?? 0) / 100) + 1 }}</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <img src="{{ asset('images/lencana.png') }}" class="stat-image" alt="Lencana"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h3 class="text-success">{{ $badgeCount }}/{{ $totalBadges }}</h3>
            <p>Lencana Didapat</p>
            <a href="/badge" class="btn btn-sm btn-outline-success mt-2">Lihat Reward</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <img src="{{ asset('images/quiz.png') }}" class="stat-image" alt="Quiz"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h3 class="text-warning">{{ $quizCompleted }}/{{ $totalQuizzes }}</h3>
            <p>Quiz Selesai</p>
            <a href="/quiz" class="btn btn-sm btn-outline-warning mt-2">Ikuti Quiz</a>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3 col-sm-6">
        <div class="card text-center h-100" onclick="location.href='/education'" style="cursor: pointer;">
            <div class="card-body">
                <img src="{{ asset('images/edukasi.png') }}" style="width: 50px; margin-bottom: 15px;"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Materi Edukasi</h5>
                <p class="small text-muted">Belajar kesehatan paru-paru</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card text-center h-100" onclick="location.href='/games'" style="cursor: pointer;">
            <div class="card-body">
                <img src="{{ asset('images/mini-game.png') }}" style="width: 50px; margin-bottom: 15px;"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Mini Games</h5>
                <p class="small text-muted">Main sambil belajar</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card text-center h-100" onclick="location.href='/quiz'" style="cursor: pointer;">
            <div class="card-body">
                <img src="{{ asset('images/quiz.png') }}" style="width: 50px; margin-bottom: 15px;"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Quiz Interaktif</h5>
                <p class="small text-muted">Uji kemampuanmu</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card text-center h-100" onclick="location.href='/badge'" style="cursor: pointer;">
            <div class="card-body">
                <img src="{{ asset('images/reward.png') }}" style="width: 50px; margin-bottom: 15px;"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Koleksi Reward</h5>
                <p class="small text-muted">Dapatkan penghargaan</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="fas fa-chart-line"></i> Rekomendasi untukmu</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <a href="/games" class="btn btn-primary recommend-btn">
                            <img src="{{ asset('images/mini-game.png') }}" alt="Game" 
                                 onerror="this.style.display='none'"> Main Game
                        </a>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <a href="/quiz" class="btn btn-success recommend-btn">
                            <img src="{{ asset('images/quiz.png') }}" alt="Quiz" 
                                 onerror="this.style.display='none'"> Ikuti Quiz
                        </a>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <a href="/education" class="btn btn-info recommend-btn">
                            <img src="{{ asset('images/edukasi.png') }}" alt="Edukasi" 
                                 onerror="this.style.display='none'"> Baca Materi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5><i class="fas fa-clock"></i> Aktivitas Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="activity-list">
                    @php
                        $activities = [];
                        if($score && $score->updated_at) {
                            $activities[] = [
                                'text' => 'Mendapat ' . number_format($score->total_score) . ' poin',
                                'time' => $score->updated_at,
                                'icon' => 'star'
                            ];
                        }
                        if($quizCompleted > 0) {
                            $activities[] = [
                                'text' => 'Menyelesaikan ' . $quizCompleted . ' quiz',
                                'time' => $score ? $score->updated_at : now(),
                                'icon' => 'check-circle'
                            ];
                        }
                        if($badgeCount > 0) {
                            $activities[] = [
                                'text' => 'Mendapat ' . $badgeCount . ' lencana',
                                'time' => $score ? $score->updated_at : now(),
                                'icon' => 'medal'
                            ];
                        }
                    @endphp
                    
                    @if(count($activities) > 0)
                        @foreach($activities as $activity)
                        <div class="activity-item">
                            <div class="activity-text">
                                <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['icon'] == 'star' ? 'warning' : ($activity['icon'] == 'medal' ? 'success' : 'info') }}"></i>
                                {{ $activity['text'] }}
                            </div>
                            <div class="activity-time">
                                {{ $activity['time']->diffForHumans() }}
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="activity-item text-center">
                            <div class="activity-text">
                                <i class="fas fa-info-circle text-muted"></i>
                                Belum ada aktivitas. Ayo mulai belajar!
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Add click effect to cards
    document.querySelectorAll('.card[onclick]').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
            if(window.playSound) window.playSound('click');
        });
    });
    
    // Add hover effect to stat cards
    document.querySelectorAll('.stat-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
</script>
@endsection