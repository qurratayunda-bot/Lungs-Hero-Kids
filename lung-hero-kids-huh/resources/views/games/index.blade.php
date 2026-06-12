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
    
    .games-header img {
        width: 60px;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .games-header h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .games-header p {
        font-size: 1rem;
        opacity: 0.9;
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
        border: 1px solid #e0e0e0;
    }
    
    .game-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    .game-image {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    
    .game-card:hover .game-image {
        transform: scale(1.1);
    }
    
    .game-card h4 {
        color: #333;
        margin: 15px 0 10px;
        font-size: 1.2rem;
        font-weight: bold;
    }
    
    .game-card p {
        color: #666;
        font-size: 0.85rem;
        line-height: 1.4;
        margin-bottom: 10px;
    }
    
    .badge-points {
        background: linear-gradient(135deg, #FF9800, #FFE66D);
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: bold;
        color: #333;
    }
    
    .info-alert {
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        border: none;
        border-radius: 20px;
        padding: 15px 20px;
        margin-top: 30px;
        text-align: center;
        color: #333;
    }
    
    /* Bounce effect */
    .bounce-effect {
        animation: cardBounce 0.3s ease;
    }
    
    @keyframes cardBounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(0.98); }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .games-header {
            padding: 20px;
        }
        .games-header h1 {
            font-size: 1.5rem;
        }
        .games-header p {
            font-size: 0.85rem;
        }
        .games-header img {
            width: 45px;
        }
        .game-card {
            padding: 15px;
        }
        .game-image {
            width: 55px;
            height: 55px;
        }
        .game-card h4 {
            font-size: 1rem;
        }
        .game-card p {
            font-size: 0.75rem;
        }
    }
    
    @media (max-width: 480px) {
        .games-header {
            padding: 15px;
        }
        .games-header h1 {
            font-size: 1.2rem;
        }
        .game-image {
            width: 45px;
            height: 45px;
        }
        .game-card h4 {
            font-size: 0.9rem;
        }
        .game-card {
            padding: 12px;
        }
        .badge-points {
            font-size: 0.6rem;
            padding: 3px 8px;
        }
        .info-alert {
            font-size: 0.8rem;
            padding: 10px 15px;
        }
    }
</style>

<div class="games-header">
    <img src="{{ asset('images/mini-game.png') }}" alt="Mini Games" 
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1 class="display-5">Pilih Game Seru</h1>
    <p>Main sambil belajar kesehatan paru-paru bersama Dr. Faeza Pulmo</p>
</div>

<div class="container">
    <div class="row g-4">
        <!-- Game 1: Tebak Gejala -->
        <div class="col-md-3 col-sm-6">
            <div class="game-card" onclick="navigateTo('/games/symptom')">
                <img src="{{ asset('images/tebak.png') }}" class="game-image" alt="Tebak Gejala"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h4>Tebak Gejala</h4>
                <p class="small">Apakah ini gejala penyakit paru-paru? Tebak dan belajar</p>
                <span class="badge-points"><i class="fas fa-star"></i> +10 poin</span>
            </div>
        </div>
        
        <!-- Game 2: Drag & Drop Sehat -->
        <div class="col-md-3 col-sm-6">
            <div class="game-card" onclick="navigateTo('/games/drag-drop')">
                <img src="{{ asset('images/drop.png') }}" class="game-image" alt="Drag & Drop Sehat"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h4>Drag & Drop Sehat</h4>
                <p class="small">Seret gambar ke kategori sehat atau tidak sehat</p>
                <span class="badge-points"><i class="fas fa-star"></i> +50 poin</span>
            </div>
        </div>
        
        <!-- Game 3: Lawan Virus -->
        <div class="col-md-3 col-sm-6">
            <div class="game-card" onclick="navigateTo('/games/fight-virus')">
                <img src="{{ asset('images/lawan.png') }}" class="game-image" alt="Lawan Virus"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h4>Lawan Virus</h4>
                <p class="small">Klik virus, hindari asap, kumpulkan oksigen</p>
                <span class="badge-points"><i class="fas fa-star"></i> High Score</span>
            </div>
        </div>
        
        <!-- Game 4: Puzzle Paru-Paru -->
        <div class="col-md-3 col-sm-6">
            <div class="game-card" onclick="navigateTo('/games/puzzle')">
                <img src="{{ asset('images/puzzle.png') }}" class="game-image" alt="Puzzle Paru-Paru"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h4>Puzzle Paru-Paru</h4>
                <p class="small">Susun gambar paru-paru menjadi lengkap</p>
                <span class="badge-points"><i class="fas fa-star"></i> +50 poin</span>
            </div>
        </div>
    </div>
    
    <!-- Info Alert -->
    <div class="info-alert">
        <i class="fas fa-info-circle"></i> 
        <strong>Tahukah Kamu?</strong> Setiap game memberikan poin yang bisa ditukar dengan badge keren. 
        Semakin banyak bermain, semakin banyak poin yang kamu kumpulkan
    </div>
</div>

<script>
    // Navigasi dengan efek bounce
    function navigateTo(url) {
        // Dapatkan elemen card yang diklik
        const activeCard = event.currentTarget;
        
        // Tambah efek bounce
        activeCard.classList.add('bounce-effect');
        
        // Mainkan suara klik
        if(window.playSound) {
            window.playSound('click');
        }
        
        // Delay navigasi agar efek terlihat
        setTimeout(() => {
            window.location.href = url;
        }, 150);
    }
    
    // Animasi fade in untuk card saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.game-card');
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
    
    // Efek hover tambahan
    document.querySelectorAll('.game-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
</script>
@endsection