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
    }
    .stat-card-profile {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    .stat-image {
        width: 50px;
        height: 50px;
        object-fit: contain;
        margin-bottom: 10px;
    }
    .level-container {
        background: linear-gradient(135deg, #FF9800, #FFE66D);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        color: #333;
    }
</style>

<div class="profile-header">
    <div class="avatar-circle">
        {{ strtoupper(substr($user->student_name ?? $user->name, 0, 1)) }}
    </div>
    <h3>{{ $user->student_name ?? $user->name }}</h3>
    <p>{{ $user->nis ? 'NIS: ' . $user->nis : '' }}</p>
    <p>Bergabung: {{ $user->created_at->format('d M Y') }}</p>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="stat-card-profile">
                <img src="{{ asset('images/poin.png') }}" class="stat-image">
                <h3 class="text-primary">{{ number_format($score->total_score ?? 0) }}</h3>
                <p>Total Poin</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card-profile">
                <img src="{{ asset('images/lencana.png') }}" class="stat-image">
                <h3 class="text-success">{{ $badgeCount }}/{{ $totalBadges }}</h3>
                <p>Lencana Didapat</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="stat-card-profile">
                <img src="{{ asset('images/quiz.png') }}" class="stat-image">
                <h3 class="text-warning">{{ $score->quiz_completed ?? 0 }}</h3>
                <p>Quiz Selesai</p>
            </div>
        </div>
    </div>
    
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="level-container">
                <h4>📈 Level Pahlawan</h4>
                <div class="level-badge" style="background: white; border-radius: 30px; padding: 8px 20px; display: inline-block;">
                    Level {{ $currentLevel }}
                </div>
                <p class="mt-2">Butuh {{ $nextLevelScore - $currentScore }} poin lagi ke Level {{ $currentLevel + 1 }}</p>
                <div class="progress" style="height: 20px;">
                    <div class="progress-bar bg-success" style="width: {{ $progressToNext }}%">
                        {{ round($progressToNext) }}%
                    </div>
                </div>
                <p class="mt-2 small">✨ Poin didapat dari: Quiz (10 poin/soal), Game Tebak Gejala, Drag & Drop, Lawan Virus</p>
            </div>
        </div>
    </div>
</div>
@endsection