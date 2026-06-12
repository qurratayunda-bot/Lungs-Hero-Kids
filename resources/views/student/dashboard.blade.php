@extends('layouts.app')

@section('content')
<style>
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
    }
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    .stat-image {
        width: 50px;
        height: 50px;
        object-fit: contain;
        margin-bottom: 10px;
    }
    .level-progress {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-top: 20px;
    }
    .level-badge {
        background: linear-gradient(135deg, #FF9800, #FFE66D);
        border-radius: 30px;
        padding: 8px 20px;
        display: inline-block;
        font-weight: bold;
    }
</style>

<div class="welcome-card">
    <h2>Halo, {{ $user->student_name ?? $user->name }}! 👋</h2>
    <p>Selamat datang di dashboard siswa Lung Hero Kids! Ayo jadi pahlawan paru-paru!</p>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <img src="{{ asset('images/poin.png') }}" class="stat-image">
            <h3 class="text-primary">{{ number_format($score->total_score ?? 0) }}</h3>
            <p>Total Poin</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <img src="{{ asset('images/lencana.png') }}" class="stat-image">
            <h3 class="text-success">{{ $badgeCount }}/{{ $totalBadges }}</h3>
            <p>Lencana Didapat</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <img src="{{ asset('images/quiz.png') }}" class="stat-image">
            <h3 class="text-warning">{{ $score->quiz_completed ?? 0 }}</h3>
            <p>Quiz Selesai</p>
        </div>
    </div>
</div>

<div class="level-progress">
    <div class="text-center">
        <div class="level-badge">Level {{ $currentLevel }}</div>
        <p class="mt-2">Butuh {{ $nextLevelScore - $currentScore }} poin lagi ke Level {{ $currentLevel + 1 }}</p>
        <div class="progress" style="height: 20px;">
            <div class="progress-bar bg-success" style="width: {{ $progressToNext }}%">
                {{ round($progressToNext) }}%
            </div>
        </div>
        <p class="text-muted mt-2">✨ Poin didapat dari: Quiz (10 poin/soal), Game Tebak Gejala, Drag & Drop, Lawan Virus</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>📚 Rekomendasi untukmu</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/student/games') }}" class="btn btn-primary">
                            <img src="{{ asset('images/mini-game.png') }}" style="width: 25px;"> Main Game
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/student/quiz') }}" class="btn btn-success">
                            <img src="{{ asset('images/quiz.png') }}" style="width: 25px;"> Ikuti Quiz
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/education') }}" class="btn btn-info">
                            <img src="{{ asset('images/edukasi.png') }}" style="width: 25px;"> Baca Materi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection