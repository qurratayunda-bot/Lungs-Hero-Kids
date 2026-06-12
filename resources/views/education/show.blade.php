@extends('layouts.app')

@section('content')
<style>
    .edu-detail {
        background: white;
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        transition: all 0.3s;
    }
    
    .edu-detail:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    
    .edu-detail-image {
        width: 150px;
        height: 150px;
        object-fit: contain;
        display: block;
        margin: 0 auto 20px;
        border-radius: 20px;
        background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
        padding: 15px;
        transition: transform 0.3s;
    }
    
    .edu-detail-image:hover {
        transform: scale(1.05);
    }
    
    .edu-title {
        text-align: center;
        font-size: 2rem;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid #667eea;
        display: inline-block;
        width: auto;
        margin-left: auto;
        margin-right: auto;
    }
    
    .edu-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        text-align: justify;
        margin-top: 20px;
    }
    
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 12px 25px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        border: none;
    }
    
    .btn-action:hover {
        transform: translateY(-3px);
        text-decoration: none;
    }
    
    .btn-quiz {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }
    
    .btn-quiz:hover {
        background: linear-gradient(135deg, #218838 0%, #1ba87a 100%);
        color: white;
    }
    
    .btn-game {
        background: linear-gradient(135deg, #ff9800 0%, #ffc107 100%);
        color: #333;
    }
    
    .btn-game:hover {
        background: linear-gradient(135deg, #e68900 0%, #e0a800 100%);
        color: #333;
    }
    
    .btn-back {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        color: white;
    }
    
    .btn-back:hover {
        background: linear-gradient(135deg, #5a6268 0%, #3d4245 100%);
        color: white;
    }
    
    .fun-fact-box {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 20px;
        padding: 20px 25px;
        margin-top: 30px;
        text-align: center;
        border-left: 5px solid #4CAF50;
    }
    
    .fun-fact-box i {
        font-size: 2rem;
        color: #4CAF50;
        margin-bottom: 10px;
        display: inline-block;
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    
    .fun-fact-box p {
        margin: 0;
        font-size: 1rem;
        color: #2e7d32;
        line-height: 1.6;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .edu-detail {
            padding: 25px;
        }
        .edu-title {
            font-size: 1.5rem;
        }
        .edu-content {
            font-size: 1rem;
            line-height: 1.6;
        }
        .edu-detail-image {
            width: 120px;
            height: 120px;
        }
        .btn-action {
            padding: 8px 18px;
            font-size: 0.9rem;
        }
        .btn-action img {
            width: 20px;
        }
    }
    
    @media (max-width: 480px) {
        .edu-detail {
            padding: 20px;
        }
        .edu-title {
            font-size: 1.2rem;
        }
        .edu-content {
            font-size: 0.9rem;
        }
        .edu-detail-image {
            width: 100px;
            height: 100px;
        }
        .btn-action {
            padding: 8px 15px;
            font-size: 0.8rem;
            width: 100%;
            justify-content: center;
        }
        .action-buttons {
            flex-direction: column;
        }
        .fun-fact-box {
            padding: 15px;
        }
        .fun-fact-box i {
            font-size: 1.5rem;
        }
        .fun-fact-box p {
            font-size: 0.85rem;
        }
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="edu-detail">
                <!-- Gambar Materi -->
                <img src="{{ $education->image ?? asset('images/edukasi.png') }}" 
                     class="edu-detail-image" 
                     alt="{{ $education->title }}"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                
                <!-- Judul Materi -->
                <h1 class="edu-title">{{ $education->title }}</h1>
                
                <!-- Konten Materi -->
                <div class="edu-content">
                    {!! nl2br(e($education->content)) !!}
                </div>
                
                <!-- Fun Fact Box -->
                <div class="fun-fact-box">
                    <i class="fas fa-lightbulb"></i>
                    <p>
                        <strong>💡 Tahukah Kamu?</strong><br>
                        {{ $education->fun_fact ?? 'Menjaga kesehatan paru-paru itu penting! Terus belajar dan jaga kesehatan ya, Hero! ✨' }}
                    </p>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="action-buttons">
                    <a href="{{ url('/quiz') }}" class="btn-action btn-quiz" id="btnQuiz">
                        <img src="{{ asset('images/quiz.png') }}" style="width: 25px;" alt="Quiz"
                             onerror="this.style.display='none'">
                        <i class="fas fa-question-circle"></i> Ikuti Quiz Sekarang
                    </a>
                    <a href="{{ url('/student/games') }}" class="btn-action btn-game" id="btnGame">
                        <img src="{{ asset('images/mini-game.png') }}" style="width: 25px;" alt="Game"
                             onerror="this.style.display='none'">
                        <i class="fas fa-gamepad"></i> Main Game
                    </a>
                </div>
                
                <!-- Tombol Kembali -->
                <div class="text-center mt-4">
                    <a href="{{ url('/education') }}" class="btn-action btn-back" id="btnBack">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Materi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk mengecek autentikasi sebelum redirect
    function checkAuthAndRedirect(url, event) {
        if (event) event.preventDefault();
        
        @auth
            // Efek klik sebelum redirect
            const btn = event?.currentTarget;
            if (btn) {
                btn.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    window.location.href = url;
                }, 150);
            } else {
                window.location.href = url;
            }
        @else
            if(confirm('🌸 Halo Hero! 🌸\n\nAnda belum login. Silakan login atau daftar terlebih dahulu untuk mengakses fitur ini.\n\nYuk jadi Pahlawan Paru-Paru bersama Dr. Faeza!')) {
                window.location.href = '{{ url("/login") }}';
            }
        @endauth
    }
    
    // Tambahkan efek bounce animation CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes bounce-animation {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .bounce-animation {
            animation: bounce-animation 0.3s ease;
        }
    `;
    document.head.appendChild(style);
    
    // Fungsi untuk menambahkan efek suara dan bounce
    function addButtonEffects() {
        const buttons = ['btnQuiz', 'btnGame', 'btnBack'];
        
        buttons.forEach(btnId => {
            const btn = document.getElementById(btnId);
            if (btn) {
                btn.addEventListener('click', function(e) {
                    // Efek bounce
                    this.classList.add('bounce-animation');
                    setTimeout(() => this.classList.remove('bounce-animation'), 300);
                    
                    // Efek suara (opsional)
                    if(window.playSound) {
                        window.playSound('click');
                    }
                });
                
                // Efek hover tambahan
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                });
            }
        });
    }
    
    // Efek hover pada gambar
    const eduImage = document.querySelector('.edu-detail-image');
    if (eduImage) {
        eduImage.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
        });
        eduImage.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }
    
    // Tambahkan auth check untuk tombol quiz dan game
    document.querySelectorAll('.btn-quiz, .btn-game').forEach(btn => {
        btn.addEventListener('click', function(e) {
            @guest
                e.preventDefault();
                if(confirm('🌸 Halo Hero! 🌸\n\nAnda belum login. Silakan login atau daftar terlebih dahulu untuk mengakses fitur ini.\n\nYuk jadi Pahlawan Paru-Paru bersama Dr. Faeza!')) {
                    window.location.href = '{{ url("/login") }}';
                }
            @endguest
        });
    });
    
    // Inisialisasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        addButtonEffects();
        
        // Animasi fade in
        const detail = document.querySelector('.edu-detail');
        if (detail) {
            detail.style.opacity = '0';
            detail.style.transform = 'translateY(20px)';
            detail.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            setTimeout(() => {
                detail.style.opacity = '1';
                detail.style.transform = 'translateY(0)';
            }, 100);
        }
    });
</script>
@endsection