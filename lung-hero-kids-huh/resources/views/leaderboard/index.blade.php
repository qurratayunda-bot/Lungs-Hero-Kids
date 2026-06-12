@extends('layouts.app')

@section('content')
<style>
    .leaderboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .leaderboard-header img {
        width: 60px;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .leaderboard-header h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .leaderboard-header p {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .leaderboard-table {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .leaderboard-table th {
        background: #667eea;
        color: white;
        padding: 15px;
        font-weight: bold;
    }
    
    .leaderboard-table td {
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #eee;
    }
    
    .leaderboard-table tr:last-child td {
        border-bottom: none;
    }
    
    .rank-1 { 
        background: #FFD700; 
        color: #333;
    }
    .rank-2 { 
        background: #C0C0C0; 
        color: #333;
    }
    .rank-3 { 
        background: #CD7F32; 
        color: #333;
    }
    
    .avatar {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 0.9rem;
        margin-right: 8px;
    }
    
    .my-rank-card {
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        border-radius: 20px;
        padding: 20px;
        margin-top: 20px;
        text-align: center;
        border: 1px solid #667eea40;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .leaderboard-header {
            padding: 20px;
        }
        .leaderboard-header h1 {
            font-size: 1.5rem;
        }
        .leaderboard-header p {
            font-size: 0.85rem;
        }
        .leaderboard-header img {
            width: 45px;
        }
        .leaderboard-table th,
        .leaderboard-table td {
            padding: 8px;
            font-size: 0.85rem;
        }
        .avatar {
            width: 28px;
            height: 28px;
            font-size: 0.75rem;
        }
        .my-rank-card {
            padding: 15px;
        }
        .my-rank-card .row {
            gap: 10px;
        }
    }
    
    @media (max-width: 576px) {
        .leaderboard-table th,
        .leaderboard-table td {
            padding: 6px;
            font-size: 0.75rem;
        }
        .avatar {
            width: 25px;
            height: 25px;
            font-size: 0.7rem;
        }
        .badge {
            font-size: 0.65rem;
        }
    }
</style>

<div class="leaderboard-header">
    <img src="{{ asset('images/leaderboard.png') }}" alt="Leaderboard" 
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1 class="display-5">Papan Peringkat Pahlawan Paru-Paru</h1>
    <p>Siapa yang paling hebat dalam menjaga kesehatan paru-paru</p>
</div>

<div class="container">
    <div class="leaderboard-table">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 15%">Rank</th>
                    <th style="width: 35%">Nama Pahlawan</th>
                    <th style="width: 20%">Poin</th>
                    <th style="width: 15%">Lencana</th>
                    <th style="width: 15%">Level</th>
                </tr>
            </thead>
            <tbody>
                @php
                use App\Models\UserScore;
                use App\Models\UserBadge;
                
                $topUsers = UserScore::with('user')
                    ->orderBy('total_score', 'desc')
                    ->take(10)
                    ->get();
                @endphp
                
                @if($topUsers->isNotEmpty())
                    @foreach($topUsers as $index => $score)
                    @php 
                        $badgeCount = UserBadge::where('user_id', $score->user_id)->count();
                        $level = floor($score->total_score / 100) + 1;
                    @endphp
                    <tr class="{{ $index == 0 ? 'rank-1' : ($index == 1 ? 'rank-2' : ($index == 2 ? 'rank-3' : '')) }}">
                        <td>
                            @if($index == 0)
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-crown text-warning"></i>
                                    <strong class="fs-5">1</strong>
                                </div>
                            @elseif($index == 1)
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-medal text-secondary"></i>
                                    <strong class="fs-5">2</strong>
                                </div>
                            @elseif($index == 2)
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-medal" style="color:#CD7F32;"></i>
                                    <strong class="fs-5">3</strong>
                                </div>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-2">#{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar">
                                    {{ strtoupper(substr($score->user->name, 0, 1)) }}
                                </div>
                                <strong>{{ $score->user->name }}</strong>
                                @if($score->user->email == 'admin@lunghero.com')
                                    <span class="badge bg-danger ms-1">Admin</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary p-2">
                                <i class="fas fa-star"></i> {{ number_format($score->total_score) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                @for($i = 0; $i < min($badgeCount, 3); $i++)
                                    <i class="fas fa-medal text-warning"></i>
                                @endfor
                                @if($badgeCount > 3)
                                    <span class="badge bg-info">+{{ $badgeCount - 3 }}</span>
                                @endif
                                @if($badgeCount == 0)
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold">Level {{ $level }}</span>
                                <div class="progress mt-1" style="height: 5px; width: 70px;">
                                    <div class="progress-bar bg-success" style="width: {{ $score->total_score % 100 }}%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted"></i>
                            <p class="mt-2">Belum ada pemain. Ayo jadi yang pertama</p>
                            <a href="/games" class="btn btn-primary mt-2">Mulai Bermain</a>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    <!-- Peringkat User yang Login -->
    @auth
        @php
        $myScore = App\Models\UserScore::where('user_id', Auth::id())->first();
        if($myScore) {
            $myRank = App\Models\UserScore::where('total_score', '>', $myScore->total_score)->count() + 1;
            $myBadgeCount = App\Models\UserBadge::where('user_id', Auth::id())->count();
            $myLevel = floor($myScore->total_score / 100) + 1;
        }
        @endphp
        
        @if(isset($myScore))
        <div class="my-rank-card">
            <i class="fas fa-user-circle fa-2x" style="color: #667eea;"></i>
            <h5 class="mt-2">Peringkatmu: <strong>#{{ $myRank }}</strong></h5>
            <div class="row mt-3">
                <div class="col-md-4">
                    <p><i class="fas fa-star text-warning"></i> Total Poin: <strong>{{ number_format($myScore->total_score) }}</strong></p>
                </div>
                <div class="col-md-4">
                    <p><i class="fas fa-medal text-warning"></i> Lencana: <strong>{{ $myBadgeCount }}</strong></p>
                </div>
                <div class="col-md-4">
                    <p><i class="fas fa-chart-line text-success"></i> Level: <strong>{{ $myLevel }}</strong></p>
                </div>
            </div>
            <div class="progress mt-2" style="height: 8px; max-width: 300px; margin: 0 auto;">
                <div class="progress-bar bg-success" style="width: {{ $myScore->total_score % 100 }}%"></div>
            </div>
            <small class="text-muted">Butuh {{ 100 - ($myScore->total_score % 100) }} poin lagi untuk naik level</small>
        </div>
        @endif
    @endauth
    
    <!-- Tombol Aksi -->
    <div class="text-center mt-4">
        <a href="/games" class="btn btn-warning btn-lg">
            <img src="{{ asset('images/mini-game.png') }}" style="width: 25px; margin-right: 5px;" 
                 onerror="this.style.display='none'"> Main Game
        </a>
        <a href="/quiz" class="btn btn-success btn-lg ms-2">
            <img src="{{ asset('images/quiz.png') }}" style="width: 25px; margin-right: 5px;" 
                 onerror="this.style.display='none'"> Ikuti Quiz
        </a>
        <a href="/education" class="btn btn-primary btn-lg ms-2">
            <img src="{{ asset('images/edukasi.png') }}" style="width: 25px; margin-right: 5px;" 
                 onerror="this.style.display='none'"> Baca Materi
        </a>
    </div>
</div>

<script>
    // Animasi fade in untuk baris tabel
    document.querySelectorAll('.leaderboard-table tbody tr').forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        setTimeout(() => {
            row.style.opacity = '1';
            row.style.transform = 'translateX(0)';
        }, index * 50);
    });
    
    // Efek hover pada icon rank
    document.querySelectorAll('.fa-crown, .fa-medal').forEach(icon => {
        icon.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.2)';
            this.style.transition = 'transform 0.3s';
        });
        icon.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Animasi fade in untuk card peringkat user
    const myRankCard = document.querySelector('.my-rank-card');
    if(myRankCard) {
        myRankCard.style.opacity = '0';
        myRankCard.style.transform = 'translateY(20px)';
        myRankCard.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        setTimeout(() => {
            myRankCard.style.opacity = '1';
            myRankCard.style.transform = 'translateY(0)';
        }, 500);
    }
</script>
@endsection