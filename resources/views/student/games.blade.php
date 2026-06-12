@extends('layouts.app')

@section('content')
<style>
    .games-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    .game-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    .game-card:hover {
        transform: translateY(-10px);
    }
    .game-image {
        width: 70px;
        height: 70px;
        object-fit: contain;
        margin-bottom: 15px;
    }
</style>

<div class="games-header">
    <img src="{{ asset('images/mini-game.png') }}" style="width: 60px;">
    <h1 class="display-5">Pilih Game Seru!</h1>
    <p>Main sambil belajar kesehatan paru-paru</p>
</div>

<div class="container">
    <div class="row g-4">
        <div class="col-md-4 col-sm-6">
            <div class="game-card" onclick="location.href='/games/symptom'">
                <img src="{{ asset('images/tebak.png') }}" class="game-image">
                <h4>Tebak Gejala</h4>
                <p class="small">Apakah ini gejala penyakit paru-paru?</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="game-card" onclick="location.href='/games/drag-drop'">
                <img src="{{ asset('images/drop.png') }}" class="game-image">
                <h4>Drag & Drop Sehat</h4>
                <p class="small">Seret ke kategori yang benar</p>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="game-card" onclick="location.href='/games/fight-virus'">
                <img src="{{ asset('images/lawan.png') }}" class="game-image">
                <h4>Lawan Virus</h4>
                <p class="small">Klik virus dan hindari asap</p>
            </div>
        </div>
    </div>
</div>
@endsection