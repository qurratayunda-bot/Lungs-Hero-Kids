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
    .badge-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        position: relative;
    }
    .badge-card:hover {
        transform: translateY(-5px);
    }
    .badge-card.locked {
        opacity: 0.6;
    }
    .badge-img {
        width: 80px;
        height: 80px;
        object-fit: contain;
    }
    .lock-icon {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 1.2rem;
        color: #999;
    }
</style>

<div class="reward-header">
    <img src="{{ asset('images/reward.png') }}" style="width: 60px;">
    <h1 class="display-5">Koleksi Reward Pahlawan!</h1>
    <p>Kumpulkan semua reward dengan belajar dan bermain!</p>
</div>

<div class="container">
    <div class="row">
        @foreach($badges as $badge)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="badge-card {{ !in_array($badge->id, $userBadges) ? 'locked' : '' }}">
                @if(!in_array($badge->id, $userBadges))
                <div class="lock-icon"><i class="fas fa-lock"></i></div>
                @endif
                <img src="{{ asset('images/' . $badge->image_file) }}" class="badge-img">
                <h5>{{ $badge->name }}</h5>
                <p>{{ $badge->description }}</p>
                <span class="badge bg-info">Butuh {{ $badge->required_score }} poin</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection