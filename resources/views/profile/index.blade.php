@extends('layouts.app')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        color: white;
        text-align: center;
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
    
    .avatar-circle {
        width: 100px;
        height: 100px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 2.5rem;
        font-weight: bold;
        color: #667eea;
        text-transform: uppercase;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        transition: transform 0.3s;
    }
    
    .avatar-circle:hover {
        transform: scale(1.05);
    }
    
    .profile-header h3 {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .profile-header p {
        margin-bottom: 5px;
        opacity: 0.9;
    }
    
    .stat-card-profile {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        transition: transform 0.3s;
        cursor: pointer;
    }
    
    .stat-card-profile:hover {
        transform: translateY(-5px);
    }
    
    .stat-image {
        width: 55px;
        height: 55px;
        object-fit: contain;
        margin-bottom: 12px;
        transition: transform 0.3s;
    }
    
    .stat-card-profile:hover .stat-image {
        transform: scale(1.1);
    }
    
    .stat-card-profile h3 {
        font-size: 1.8rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .stat-card-profile p {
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
    
    .progress {
        height: 25px;
        border-radius: 15px;
    }
    
    .progress-bar {
        border-radius: 15px;
        font-weight: bold;
    }
    
    .recommend-card {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 15px;
        padding: 15px;
        text-align: center;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    
    .recommend-card:hover {
        transform: translateY(-3px);
    }
    
    .recommend-card p {
        margin-bottom: 10px;
        color: #333;
    }
    
    .badge-item {
        text-align: center;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    
    .badge-item:hover {
        transform: scale(1.05);
    }
    
    .badge-item img {
        width: 50px;
        height: 50px;
        object-fit: contain;
        margin-bottom: 5px;
    }
    
    .badge-item small {
        font-size: 0.7rem;
        display: block;
        color: #666;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .profile-header {
            padding: 20px;
        }
        .avatar-circle {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }
        .profile-header h3 {
            font-size: 1.2rem;
        }
        .stat-card-profile h3 {
            font-size: 1.3rem;
        }
        .stat-image {
            width: 40px;
            height: 40px;
        }
        .badge-item img {
            width: 40px;
            height: 40px;
        }
        .recommend-card p {
            font-size: 0.85rem;
        }
        .btn-sm {
            padding: 4px 8px;
            font-size: 0.7rem;
        }
    }
    
    @media (max-width: 480px) {
        .avatar-circle {
            width: 55px;
            height: 55px;
            font-size: 1.3rem;
        }
        .stat-card-profile {
            padding: 12px;
        }
        .stat-card-profile h3 {
            font-size: 1rem;
        }
        .stat-image {
            width: 35px;
            height: 35px;
        }
        .progress {
            height: 20px;
            font-size: 0.7rem;
        }
        .badge-item img {
            width: 35px;
            height: 35px;
        }
    }
</style>

<div class="profile-header">
    <div class="avatar-circle">
        {{ strtoupper(substr(Auth::user()->student_name ?? Auth::user()->name, 0, 1)) }}
    </div>
    <h3>{{ Auth::user()->student_name ?? Auth::user()->name }}</h3>
    <p><i class="fas fa-envelope"></i> {{ Auth::user()->email }}</p>
    <p><i class="fas fa-calendar-alt"></i> Bergabung: {{ Auth::user()->created_at->format('d M Y') }}</p>
</div>

<div class="container">
    <div class="row">
        @php
            use App\Models\UserScore;
            use App\Models\UserBadge;
            use App\Models\Badge;
            
            $score = UserScore::where('user_id', Auth::id())->first();
            $badgeCount = UserBadge::where('user_id', Auth::id())->count();
            $totalBadges = Badge::count();
            $currentLevel = floor(($score->total_score ?? 0) / 100) + 1;
        @endphp
        
        <!-- Total Poin -->
        <div class="col-md-4 mb-4">
            <div class="stat-card-profile" onclick="window.location.href='/games'">
                <img src="{{ asset('images/poin.png') }}" class="stat-image" alt="Total Poin"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h3 class="text-primary">{{ number_format($score->total_score ?? 0) }}</h3>
                <p>Total Poin</p>
            </div>
        </div>
        
        <!-- Lencana Didapat -->
        <div class="col-md-4 mb-4">
            <div class="stat-card-profile" onclick="window.location.href='/badge'">
                <img src="{{ asset('images/lencana.png') }}" class="stat-image" alt="Lencana Didapat"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h3 class="text-success">{{ $badgeCount }}/{{ $totalBadges }}</h3>
                <p>Lencana Didapat</p>
            </div>
        </div>
        
        <!-- Quiz Selesai -->
        <div class="col-md-4 mb-4">
            <div class="stat-card-profile" onclick="window.location.href='/quiz'">
                <img src="{{ asset('images/quiz.png') }}" class="stat-image" alt="Quiz Selesai"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h3 class="text-warning">{{ $score->quiz_completed ?? 0 }}</h3>
                <p>Quiz Selesai</p>
            </div>
        </div>
    </div>
    
    <!-- Progress Level Card -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-chart-line"></i> 📈 Progress Level</h5>
                </div>
                <div class="card-body">
                    @php
                        $currentLevelNum = floor(($score->total_score ?? 0) / 100);
                        $nextLevelPoints = ($currentLevelNum + 1) * 100;
                        $currentPoints = $score->total_score ?? 0;
                        $pointsNeeded = $nextLevelPoints - $currentPoints;
                        $percentage = $nextLevelPoints > 0 ? ($currentPoints / $nextLevelPoints) * 100 : 0;
                        $progressToNext = min(100, ($currentPoints / $nextLevelPoints) * 100);
                    @endphp
                    
                    <div class="text-center mb-3">
                        <span class="badge bg-warning fs-5 p-2">
                            <i class="fas fa-star"></i> Level {{ $currentLevel }}
                        </span>
                        <p class="mt-2 mb-0">
                            <strong>Butuh {{ number_format($pointsNeeded) }} poin lagi ke Level {{ $currentLevel + 1 }}</strong>
                        </p>
                    </div>
                    
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" style="width: {{ $progressToNext }}%">
                            {{ round($progressToNext) }}%
                        </div>
                    </div>
                    
                    <div class="row mt-3 text-center">
                        <div class="col-md-3 col-6">
                            <small class="text-muted">Level Saat Ini</small>
                            <p class="fw-bold mb-0">{{ $currentLevel }}</p>
                        </div>
                        <div class="col-md-3 col-6">
                            <small class="text-muted">Poin Saat Ini</small>
                            <p class="fw-bold mb-0">{{ number_format($currentPoints) }}</p>
                        </div>
                        <div class="col-md-3 col-6">
                            <small class="text-muted">Target Level</small>
                            <p class="fw-bold mb-0">{{ $currentLevel + 1 }}</p>
                        </div>
                        <div class="col-md-3 col-6">
                            <small class="text-muted">Target Poin</small>
                            <p class="fw-bold mb-0">{{ number_format($nextLevelPoints) }}</p>
                        </div>
                    </div>
                    
                    <p class="text-muted mt-3 small text-center">
                        <i class="fas fa-info-circle"></i> Poin didapat dari: 
                        Quiz (10 poin/soal), Game Tebak Gejala (10 poin/jawaban benar), 
                        Drag & Drop (10 poin/item benar), Lawan Virus (10-20 poin/virus)
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <!-- Progress Menuju Level Berikutnya -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-chart-line"></i> Progress Menuju Level Berikutnya</h5>
                </div>
                <div class="card-body">
                    @php
                        $currentLevelNum = floor(($score->total_score ?? 0) / 100);
                        $nextLevelPoints = ($currentLevelNum + 1) * 100;
                        $currentPoints = $score->total_score ?? 0;
                        $pointsNeeded = $nextLevelPoints - $currentPoints;
                        $percentage = $nextLevelPoints > 0 ? ($currentPoints / $nextLevelPoints) * 100 : 0;
                    @endphp
                    <div class="text-center mb-3">
                        <span class="badge bg-warning text-dark p-2">Level {{ $currentLevel }}</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min($percentage, 100) }}%">
                            {{ number_format($currentPoints) }} / {{ $nextLevelPoints }}
                        </div>
                    </div>
                    <p class="mt-3 text-center">Butuh {{ number_format($pointsNeeded) }} poin lagi untuk naik ke Level {{ $currentLevel + 1 }}</p>
                </div>
            </div>
        </div>
        
        <!-- Lencana Terbaru -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5><i class="fas fa-medal"></i> Lencana Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $recentBadges = \App\Models\UserBadge::with('badge')
                                ->where('user_id', Auth::id())
                                ->orderBy('created_at', 'desc')
                                ->take(4)
                                ->get();
                        @endphp
                        
                        @if($recentBadges->isNotEmpty())
                            @foreach($recentBadges as $ub)
                            <div class="col-3 badge-item">
                                <img src="{{ asset('images/' . $ub->badge->image) }}" alt="{{ $ub->badge->name }}"
                                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                                <small>{{ $ub->badge->name }}</small>
                            </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center">
                                <i class="fas fa-info-circle fa-2x text-muted"></i>
                                <p class="mt-2">Belum ada lencana. Ayo main game dan quiz</p>
                                <a href="/games" class="btn btn-primary btn-sm mt-2">Main Game Sekarang</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Rekomendasi untukmu -->
    <div class="row mt-4 mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5><i class="fas fa-thumbs-up"></i> Rekomendasi untukmu</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="recommend-card">
                                <p>Coba Game <strong>Tebak Gejala</strong></p>
                                <a href="/games/symptom" class="btn btn-primary btn-sm">
                                    <img src="{{ asset('images/mini-game.png') }}" style="width: 18px; margin-right: 5px;" 
                                         onerror="this.style.display='none'"> Main
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="recommend-card">
                                <p>Ikuti <strong>Quiz</strong> untuk poin</p>
                                <a href="/quiz" class="btn btn-success btn-sm">
                                    <img src="{{ asset('images/quiz.png') }}" style="width: 18px; margin-right: 5px;" 
                                         onerror="this.style.display='none'"> Quiz
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="recommend-card">
                                <p>Baca <strong>Materi Edukasi</strong></p>
                                <a href="/education" class="btn btn-info btn-sm">
                                    <img src="{{ asset('images/edukasi.png') }}" style="width: 18px; margin-right: 5px;" 
                                         onerror="this.style.display='none'"> Baca
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Add click effect to stat cards
    document.querySelectorAll('.stat-card-profile').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });
    
    // Add hover effect to avatar
    const avatar = document.querySelector('.avatar-circle');
    if(avatar) {
        avatar.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
        });
        avatar.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }
    
    // Add hover effect to badge items
    document.querySelectorAll('.badge-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
        });
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
</script>
@endsection