@extends('layouts.app')

@section('content')
<style>
    .reward-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .reward-header img {
        width: 60px;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .reward-header h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .reward-header p {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .badge-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        position: relative;
        border: 1px solid #e0e0e0;
    }
    
    .badge-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    .badge-card.locked {
        opacity: 0.65;
        filter: grayscale(0.2);
    }
    
    .badge-card.unlocked {
        border: 2px solid #4CAF50;
        background: linear-gradient(135deg, #f5f7fa 0%, #e8f5e9 100%);
    }
    
    .badge-img {
        width: 85px;
        height: 85px;
        object-fit: contain;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    
    .badge-card:hover .badge-img {
        transform: scale(1.05);
    }
    
    .badge-card h5 {
        font-weight: bold;
        margin: 10px 0;
        color: #333;
        font-size: 1rem;
    }
    
    .badge-card p {
        font-size: 0.8rem;
        color: #666;
        margin-bottom: 12px;
        min-height: 55px;
    }
    
    .lock-icon {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 1.2rem;
        color: #999;
    }
    
    .badge-points {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: bold;
    }
    
    .badge-points.required {
        background: #FF9800;
        color: #333;
    }
    
    .badge-points.earned {
        background: #4CAF50;
        color: white;
    }
    
    .motivation-section {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8f5e9 100%);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        margin-top: 30px;
    }
    
    .progress-reward {
        width: 100%;
        margin-top: 12px;
    }
    
    .progress-reward .progress {
        height: 6px;
        border-radius: 10px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .reward-header {
            padding: 20px;
        }
        .reward-header h1 {
            font-size: 1.5rem;
        }
        .reward-header p {
            font-size: 0.85rem;
        }
        .reward-header img {
            width: 45px;
        }
        .badge-card {
            padding: 15px;
        }
        .badge-img {
            width: 60px;
            height: 60px;
        }
        .badge-card h5 {
            font-size: 0.9rem;
        }
        .badge-card p {
            font-size: 0.7rem;
            min-height: 45px;
        }
        .motivation-section {
            padding: 20px;
        }
        .motivation-section h4 {
            font-size: 1.1rem;
        }
        .motivation-section .btn {
            margin: 5px;
            font-size: 0.8rem;
        }
    }
    
    @media (max-width: 480px) {
        .reward-header {
            padding: 15px;
        }
        .reward-header h1 {
            font-size: 1.2rem;
        }
        .badge-img {
            width: 50px;
            height: 50px;
        }
        .badge-card h5 {
            font-size: 0.8rem;
        }
    }
</style>

<div class="reward-header">
    <img src="{{ asset('images/reward.png') }}" alt="Reward" 
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1 class="display-5">Koleksi Reward Pahlawan</h1>
    <p>Kumpulkan semua reward dengan belajar dan bermain bersama Dr. Faeza Pulmo</p>
</div>

<div class="container mb-5">
    <div class="row">
        @php
        use App\Models\Badge;
        use App\Models\UserBadge;
        use App\Models\UserScore;
        
        $badges = Badge::orderBy('required_score', 'asc')->get();
        $userBadges = [];
        $totalScore = 0;
        
        if(Auth::check()) {
            $userBadges = UserBadge::where('user_id', Auth::id())->pluck('badge_id')->toArray();
            $userScore = UserScore::where('user_id', Auth::id())->first();
            $totalScore = $userScore ? $userScore->total_score : 0;
        }
        @endphp
        
        <!-- Menampilkan total skor user -->
        @auth
        <div class="col-12 mb-4">
            <div class="alert alert-info text-center" style="background: rgba(102, 126, 234, 0.1); border: none; border-radius: 20px;">
                <i class="fas fa-star fa-2x text-warning"></i>
                <h4 class="mt-2">Total Skormu: <strong>{{ number_format($totalScore) }} poin</strong></h4>
                <p class="mb-0">Terus bermain untuk mengumpulkan lebih banyak reward</p>
                <div class="progress mt-3" style="height: 10px; max-width: 300px; margin: 0 auto;">
                    @php
                        $nextBadge = Badge::where('required_score', '>', $totalScore)->orderBy('required_score', 'asc')->first();
                        $nextRequired = $nextBadge ? $nextBadge->required_score : max($totalScore, 1);
                        $nextPercentage = $nextRequired > 0 ? min(100, ($totalScore / $nextRequired) * 100) : 100;
                    @endphp
                    <div class="progress-bar bg-success" style="width: {{ $nextPercentage }}%"></div>
                </div>
                @if($nextBadge)
                <small class="text-muted mt-2 d-block">Butuh {{ number_format($nextRequired - $totalScore) }} poin lagi untuk reward <strong>{{ $nextBadge->name }}</strong></small>
                @endif
            </div>
        </div>
        @endauth
        
        @foreach($badges as $badge)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="badge-card {{ in_array($badge->id, $userBadges) ? 'unlocked' : 'locked' }}">
                @if(!in_array($badge->id, $userBadges))
                <div class="lock-icon"><i class="fas fa-lock"></i></div>
                @endif
                
                @php 
                    $imageFile = $badge->image_file ?? ($badge->image ?? $badge->name . '.png');
                @endphp
                <img src="{{ asset('images/' . $imageFile) }}" class="badge-img" alt="{{ $badge->name }}" 
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                
                <h5>
                    {{ $badge->name }}
                    @if(in_array($badge->id, $userBadges))
                        <i class="fas fa-check-circle" style="color: #4CAF50; font-size: 0.8rem;"></i>
                    @endif
                </h5>
                
                <p>{{ $badge->description ?? 'Reward spesial untuk pahlawan paru-paru' }}</p>
                
                @if(in_array($badge->id, $userBadges))
                    <span class="badge-points earned">
                        <i class="fas fa-check"></i> Sudah Didapatkan
                    </span>
                @else
                    <span class="badge-points required">
                        <i class="fas fa-lock"></i> Butuh {{ number_format($badge->required_score) }} poin
                    </span>
                    @if(Auth::check())
                        <div class="progress-reward">
                            <div class="progress">
                                @php 
                                    $progressPercent = min(100, ($totalScore / max($badge->required_score, 1)) * 100);
                                @endphp
                                <div class="progress-bar bg-info" style="width: {{ $progressPercent }}%"></div>
                            </div>
                            <small class="text-muted">
                                @php 
                                    $remaining = $badge->required_score - $totalScore;
                                    if($remaining > 0) {
                                        echo 'Kurang ' . number_format($remaining) . ' poin lagi';
                                    } else {
                                        echo 'Main lagi untuk membuka reward ini';
                                    }
                                @endphp
                            </small>
                        </div>
                    @endif
                @endif
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Motivasi Section - Tanpa Emoji -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="motivation-section">
                <h4 class="mt-2">Teruslah Belajar dan Bermain</h4>
                <p class="mb-3">Setiap game yang kamu mainkan dan quiz yang kamu jawab akan menambah poinmu. 
                   Kumpulkan poin sebanyak-banyaknya untuk mendapatkan semua reward keren ini</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="/games" class="btn btn-primary">
                        <img src="{{ asset('images/mini-game.png') }}" style="width: 20px; margin-right: 5px;" 
                             onerror="this.style.display='none'"> Main Game Sekarang
                    </a>
                    <a href="/quiz" class="btn btn-success">
                        <img src="{{ asset('images/quiz.png') }}" style="width: 20px; margin-right: 5px;" 
                             onerror="this.style.display='none'"> Ikuti Quiz
                    </a>
                    <a href="/education" class="btn btn-info">
                        <img src="{{ asset('images/edukasi.png') }}" style="width: 20px; margin-right: 5px;" 
                             onerror="this.style.display='none'"> Belajar Dulu
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistik Reward -->
    @auth
    <div class="row mt-4">
        <div class="col-12">
            <div class="text-center">
                <hr>
                <p class="text-muted">
                    <i class="fas fa-medal"></i> Kamu telah mengumpulkan <strong>{{ count($userBadges) }}</strong> dari <strong>{{ $badges->count() }}</strong> reward
                    ({{ round((count($userBadges) / max($badges->count(), 1)) * 100) }}%)
                </p>
                <div class="progress" style="height: 5px; max-width: 200px; margin: 0 auto;">
                    <div class="progress-bar bg-warning" style="width: {{ (count($userBadges) / max($badges->count(), 1)) * 100 }}%"></div>
                </div>
            </div>
        </div>
    </div>
    @endauth
</div>

<script>
    // Add bounce effect on badge cards
    document.querySelectorAll('.badge-card').forEach(card => {
        card.addEventListener('click', function() {
            this.classList.add('bounce-animation');
            setTimeout(() => this.classList.remove('bounce-animation'), 500);
            
            if(window.playSound) {
                window.playSound('click');
            }
        });
    });
    
    // Fade in animation for cards
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.badge-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
    
    // Bounce animation keyframe
    const style = document.createElement('style');
    style.textContent = `
        .bounce-animation {
            animation: cardBounce 0.3s ease;
        }
        @keyframes cardBounce {
            0%,100% { transform: scale(1); }
            50% { transform: scale(0.98); }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection