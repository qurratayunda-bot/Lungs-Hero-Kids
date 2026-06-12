@extends('layouts.app')

@section('content')
<style>
    .edu-detail {
        background: var(--card-bg, white);
        border-radius: 30px;
        padding: 35px;
        box-shadow: 0 5px 15px var(--shadow-color, rgba(0,0,0,0.1));
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .edu-detail:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px var(--hover-shadow, rgba(0,0,0,0.15));
    }
    
    .edu-detail-image {
        width: 180px;
        height: 180px;
        object-fit: contain;
        display: block;
        margin: 0 auto 25px;
        border-radius: 20px;
        background: #f5f5f5;
        padding: 15px;
        transition: transform 0.3s;
    }
    
    .edu-detail-image:hover {
        transform: scale(1.05);
    }
    
    .edu-detail h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 20px;
        color: var(--text-color, #333);
        text-align: center;
        border-bottom: 3px solid #667eea;
        display: inline-block;
        padding-bottom: 10px;
        width: auto;
        margin-left: auto;
        margin-right: auto;
    }
    
    .edu-detail .lead {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--text-color, #555);
        text-align: justify;
        margin-top: 20px;
    }
    
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 35px;
        flex-wrap: wrap;
    }
    
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 25px;
        border-radius: 40px;
        font-weight: bold;
        transition: all 0.3s;
        text-decoration: none;
        font-size: 1rem;
    }
    
    .btn-action img {
        width: 25px;
        height: 25px;
        object-fit: contain;
    }
    
    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .btn-quiz {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: none;
    }
    
    .btn-game {
        background: linear-gradient(135deg, #ff9800 0%, #ffc107 100%);
        color: #333;
        border: none;
    }
    
    .btn-back {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 40px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }
    
    .btn-back:hover {
        transform: translateX(-5px);
        color: white;
    }
    
    .fun-fact-box {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 20px;
        padding: 20px;
        margin-top: 30px;
        text-align: center;
    }
    
    .fun-fact-box i {
        font-size: 2rem;
        color: #4CAF50;
        margin-bottom: 10px;
        display: block;
    }
    
    .fun-fact-box p {
        margin: 0;
        font-size: 0.95rem;
        color: #2e7d32;
    }
    
    /* Dark mode styles */
    [data-theme="dark"] .edu-detail {
        background: #1e1e2a;
        color: #f5f5f5;
    }
    
    [data-theme="dark"] .edu-detail h1 {
        color: #f5f5f5;
        border-bottom-color: #8b9eff;
    }
    
    [data-theme="dark"] .edu-detail .lead {
        color: #cccccc;
    }
    
    [data-theme="dark"] .fun-fact-box {
        background: #1a3a2a;
    }
    
    [data-theme="dark"] .fun-fact-box p {
        color: #a5d6a7;
    }
    
    [data-theme="dark"] .edu-detail-image {
        background: #2a2a3a;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .edu-detail {
            padding: 20px;
        }
        
        .edu-detail-image {
            width: 130px;
            height: 130px;
        }
        
        .edu-detail h1 {
            font-size: 1.5rem;
        }
        
        .edu-detail .lead {
            font-size: 1rem;
        }
        
        .btn-action {
            padding: 8px 18px;
            font-size: 0.85rem;
        }
        
        .btn-action img {
            width: 20px;
            height: 20px;
        }
        
        .fun-fact-box {
            padding: 15px;
        }
        
        .fun-fact-box i {
            font-size: 1.5rem;
        }
    }
    
    @media (max-width: 480px) {
        .edu-detail {
            padding: 15px;
        }
        
        .edu-detail-image {
            width: 100px;
            height: 100px;
        }
        
        .edu-detail h1 {
            font-size: 1.2rem;
        }
        
        .action-buttons {
            gap: 10px;
        }
        
        .btn-action {
            padding: 8px 12px;
            font-size: 0.75rem;
        }
        
        .btn-action img {
            width: 16px;
            height: 16px;
        }
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <div class="edu-detail">
                <!-- Gambar Materi -->
                <img src="{{ $education->image }}" class="edu-detail-image" alt="{{ $education->title }}"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                
                <!-- Judul Materi -->
                <h1 class="text-center">{{ $education->title }}</h1>
                
                <!-- Konten Materi -->
                <p class="lead">{{ $education->content }}</p>
                
                <!-- Fun Fact Box -->
                <div class="fun-fact-box">
                    <i class="fas fa-lightbulb"></i>
                    <p>
                        <strong>💡 Tahukah kamu?</strong><br>
                        {{ getFunFact($education->title) }}
                    </p>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="action-buttons">
                    <a href="/quiz" class="btn-action btn-quiz" id="btnQuiz">
                        <img src="{{ asset('images/quiz.png') }}" alt="Quiz" 
                             onerror="this.style.display='none'">
                        <i class="fas fa-question-circle"></i> Ikuti Quiz Sekarang
                    </a>
                    <a href="/games" class="btn-action btn-game" id="btnGame">
                        <img src="{{ asset('images/mini-game.png') }}" alt="Game" 
                             onerror="this.style.display='none'">
                        <i class="fas fa-gamepad"></i> Main Game
                    </a>
                </div>
                
                <!-- Tombol Kembali -->
                <div class="text-center mt-4">
                    <a href="/education" class="btn-back" id="btnBack">
                        <i class="fas fa-arrow-left"></i> Kembali ke Materi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk mendapatkan fun fact berdasarkan judul
    function getFunFact(title) {
        const facts = {
            'Apa itu Paru-paru': '🫁 Paru-paru orang dewasa bisa menampung sekitar 5-6 liter udara! Itu sebesar 2-3 botol air mineral!',
            'Bagaimana Cara Bernapas': '💨 Setiap hari kita bernapas sekitar 20.000 kali! Seperti menekan tombol ribuan kali dalam sehari!',
            'Makanan Sehat untuk Paru-Paru': '🍎 Buah apel, jeruk, dan tomat mengandung antioksidan yang membantu menjaga fungsi paru-paru tetap prima!',
            'Kenapa Harus Pakai Masker': '😷 Masker bisa melindungi kita dari virus dan debu! Pakai masker saat di tempat ramai ya!',
            'Olahraga untuk Paru-Paru Sehat': '🏃 Olahraga seperti lari, renang, dan bersepeda membuat paru-paru lebih kuat dan sehat!',
            'Bahaya Asap Rokok': '🚭 Asap rokok mengandung ribuan bahan kimia berbahaya! Jauhi asap rokok demi paru-paru sehat!'
        };
        
        for(let key in facts) {
            if(title.includes(key)) {
                return facts[key];
            }
        }
        return '✨ Menjaga kesehatan paru-paru itu penting! Terus belajar dan jaga kesehatan ya, Hero! ✨';
    }
    
    // Animasi fade in saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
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
    
    // Efek suara saat tombol diklik
    const btnQuiz = document.getElementById('btnQuiz');
    const btnGame = document.getElementById('btnGame');
    const btnBack = document.getElementById('btnBack');
    
    function addClickSound(btn) {
        if (btn) {
            btn.addEventListener('click', function(e) {
                if (window.playSound) {
                    window.playSound('click');
                }
                // Efek bounce
                this.classList.add('bounce-animation');
                setTimeout(() => this.classList.remove('bounce-animation'), 300);
            });
        }
    }
    
    addClickSound(btnQuiz);
    addClickSound(btnGame);
    addClickSound(btnBack);
    
    // Tambahkan style untuk bounce animation jika belum ada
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
</script>
@endsection