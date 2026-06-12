@extends('layouts.app')

@section('content')
<style>
    .about-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 40px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .about-header img {
        width: 100px;
        height: 100px;
        object-fit: contain;
        margin-bottom: 20px;
        animation: float 3s ease-in-out infinite;
        background: rgba(255,255,255,0.15);
        padding: 12px;
        border-radius: 25px;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .doctor-profile {
        background: rgba(255,255,255,0.15);
        border-radius: 80px;
        padding: 35px;
        display: inline-block;
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
        backdrop-filter: blur(5px);
        transition: transform 0.3s;
    }
    
    .doctor-profile:hover {
        transform: translateY(-5px);
    }
    
    .doctor-image {
        width: 180px;
        height: 180px;
        object-fit: contain;
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        margin-bottom: 15px;
        background: rgba(255,255,255,0.9);
        border-radius: 50%;
        padding: 12px;
    }
    
    .doctor-name {
        font-size: 1.8rem;
        font-weight: bold;
        margin-top: 10px;
    }
    
    .doctor-role {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 15px;
    }
    
    .doctor-description {
        font-size: 1rem;
        line-height: 1.6;
        margin: 15px 0;
        text-align: center;
        padding: 0 15px;
    }
    
    .doctor-quote {
        font-size: 1.1rem;
        font-style: italic;
        padding: 12px 25px;
        background: rgba(255,255,255,0.25);
        border-radius: 50px;
        display: inline-block;
        margin-top: 15px;
    }
    
    .doctor-quote i {
        margin: 0 5px;
    }
    
    .about-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s;
        opacity: 0;
        transform: translateY(20px);
    }
    
    .about-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    .about-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .about-card h3 {
        color: #667eea;
        margin-bottom: 15px;
        font-weight: bold;
    }
    
    .feature-icon {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin-bottom: 10px;
        transition: transform 0.3s;
    }
    
    .feature-icon:hover {
        transform: scale(1.1);
    }
    
    .feature-item {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s;
        height: 100%;
        opacity: 0;
        transform: translateY(20px);
    }
    
    .feature-item.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    .feature-item:hover {
        transform: translateY(-5px);
        background: #e8f0fe;
    }
    
    .feature-item p {
        margin-bottom: 0;
        color: #666;
        font-size: 0.85rem;
    }
    
    .feature-item h5 {
        margin-top: 10px;
        margin-bottom: 5px;
        font-size: 1rem;
        font-weight: bold;
    }
    
    .btn-custom {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 28px;
        border-radius: 40px;
        font-weight: bold;
        transition: all 0.3s;
        text-decoration: none;
        font-size: 1rem;
    }
    
    .btn-custom img {
        width: 24px;
        height: 24px;
        object-fit: contain;
    }
    
    .btn-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .alert-sdg {
        background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
        border: none;
        border-radius: 15px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .alert-sdg i {
        font-size: 2rem;
        color: #4CAF50;
    }
    
    .alert-sdg div {
        flex: 1;
    }
    
    .alert-sdg strong {
        color: #667eea;
    }
    
    @keyframes bounce-animation {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    
    .bounce-animation {
        animation: bounce-animation 0.3s ease;
    }
    
    /* Responsive styles */
    @media (max-width: 992px) {
        .doctor-image {
            width: 150px;
            height: 150px;
        }
        .doctor-name {
            font-size: 1.5rem;
        }
        .doctor-description {
            font-size: 0.95rem;
        }
    }
    
    @media (max-width: 768px) {
        .about-header {
            padding: 25px;
        }
        
        .about-header h1 {
            font-size: 1.5rem;
        }
        
        .about-header p {
            font-size: 0.85rem;
        }
        
        .about-header img {
            width: 70px;
            height: 70px;
            padding: 8px;
        }
        
        .doctor-profile {
            padding: 20px;
        }
        
        .doctor-image {
            width: 120px;
            height: 120px;
            padding: 8px;
        }
        
        .doctor-name {
            font-size: 1.3rem;
        }
        
        .doctor-role {
            font-size: 0.9rem;
        }
        
        .doctor-description {
            font-size: 0.85rem;
            padding: 0;
        }
        
        .doctor-quote {
            font-size: 0.85rem;
            padding: 8px 18px;
        }
        
        .feature-icon {
            width: 45px;
            height: 45px;
        }
        
        .feature-item h5 {
            font-size: 0.85rem;
        }
        
        .feature-item p {
            font-size: 0.7rem;
        }
        
        .btn-custom {
            padding: 8px 18px;
            font-size: 0.85rem;
        }
        
        .btn-custom img {
            width: 20px;
            height: 20px;
        }
        
        .text-center .btn-custom {
            display: inline-block;
            margin-bottom: 10px;
        }
        
        .about-card {
            padding: 18px;
        }
        
        .about-card h3 {
            font-size: 1.2rem;
        }
        
        .alert-sdg {
            flex-direction: column;
            text-align: center;
        }
        
        .alert-sdg i {
            margin-bottom: 10px;
        }
    }
    
    @media (max-width: 576px) {
        .btn-custom {
            display: block;
            width: 100%;
            text-align: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        
        .btn-custom.ms-2 {
            margin-left: 0 !important;
        }
        
        .feature-item {
            padding: 10px;
        }
        
        .doctor-quote {
            font-size: 0.75rem;
            padding: 6px 15px;
        }
    }
</style>

<div class="about-header">
    <img src="{{ asset('images/about.png') }}" alt="Tentang Lung Hero Kids"
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1 class="display-5">Tentang Lung Hero Kids</h1>
    <p>Belajar, Bermain, Menjadi Pahlawan Paru-Paru Sejak Dini</p>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <!-- Profil Dr. Faeza Pulmo -->
            <div class="about-card" id="doctorCard">
                <div class="doctor-profile">
                    <img src="{{ asset('images/pulmo.png') }}" class="doctor-image" alt="Dr. Faeza Pulmo"
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
                    <div class="doctor-name">Dr. Faeza Pulmo</div>
                    <div class="doctor-role">Mentor Kesehatan Paru-Paru</div>
                    <div class="doctor-description">
                        Dr. Faeza Pulmo adalah dokter spesialis paru anak yang membimbing para Hero dalam memahami cara kerja paru-paru, menjaga kesehatan pernapasan, dan menyelesaikan berbagai misi kesehatan.
                    </div>
                    <div class="doctor-quote">
                        <i class="fas fa-quote-left"></i> Ayo Hero, kita pelajari rahasia paru-paru sehat! <i class="fas fa-quote-right"></i>
                    </div>
                </div>
            </div>
            
            <!-- Apa itu Lung Hero Kids -->
            <div class="about-card">
                <h3><i class="fas fa-question-circle"></i> Apa itu Lung Hero Kids?</h3>
                <p>Lung Hero Kids adalah website edukasi kesehatan berbasis game interaktif untuk anak-anak usia TK hingga SD awal. Website ini membantu anak-anak belajar menjaga kesehatan paru-paru dengan cara yang menyenangkan bersama Dr. Faeza Pulmo!</p>
            </div>
            
            <!-- Visi & Misi -->
            <div class="about-card">
                <h3><i class="fas fa-bullseye"></i> Visi & Misi</h3>
                <p><strong>Visi:</strong> Menjadi platform edukasi kesehatan nomor 1 untuk anak-anak di Indonesia yang menggabungkan pembelajaran dan permainan.</p>
                <p><strong>Misi:</strong> Membantu anak-anak belajar menjaga kesehatan paru-paru dengan metode bermain interaktif yang menyenangkan dan mudah dipahami.</p>
            </div>
            
            <!-- Fitur Unggulan -->
            <div class="about-card">
                <h3><i class="fas fa-star"></i> Fitur Unggulan</h3>
                <div class="row text-center mt-3">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="feature-item">
                            <img src="{{ asset('images/edukasi.png') }}" class="feature-icon" alt="Edukasi"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML+='<i class=\'fas fa-book fa-2x\' style=\'color:#667eea\'></i>'">
                            <h5>Materi Edukasi</h5>
                            <p>Belajar dengan gambar dan teks sederhana</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="feature-item">
                            <img src="{{ asset('images/mini-game.png') }}" class="feature-icon" alt="Games"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML+='<i class=\'fas fa-gamepad fa-2x\' style=\'color:#667eea\'></i>'">
                            <h5>Mini Games</h5>
                            <p>Tebak Gejala, Drag & Drop, Puzzle, Lawan Virus</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="feature-item">
                            <img src="{{ asset('images/quiz.png') }}" class="feature-icon" alt="Quiz"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML+='<i class=\'fas fa-question-circle fa-2x\' style=\'color:#667eea\'></i>'">
                            <h5>Quiz Interaktif</h5>
                            <p>Uji pemahaman dengan quiz seru</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="feature-item">
                            <img src="{{ asset('images/reward.png') }}" class="feature-icon" alt="Reward"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML+='<i class=\'fas fa-medal fa-2x\' style=\'color:#667eea\'></i>'">
                            <h5>Reward & Badge</h5>
                            <p>Kumpulkan badge dan jadi pahlawan</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- SDGs yang Didukung -->
            <div class="about-card">
                <h3><i class="fas fa-hand-holding-heart"></i> SDGs yang Didukung</h3>
                <div class="alert-sdg">
                    <i class="fas fa-heartbeat"></i>
                    <div>
                        <strong>SDG 3: Good Health and Well-being</strong>
                        <p class="mb-0 mt-1">Meningkatkan kesadaran kesehatan anak dan pencegahan penyakit pernapasan untuk mencapai kehidupan yang sehat dan sejahtera.</p>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="text-center mt-4 mb-5">
                <a href="/education" class="btn btn-primary btn-custom me-3" id="btnBelajar">
                    <img src="{{ asset('images/edukasi.png') }}" alt="Edukasi" 
                         onerror="this.style.display='none'">
                    Mulai Belajar
                </a>
                <a href="/games" class="btn btn-success btn-custom" id="btnGame">
                    <img src="{{ asset('images/mini-game.png') }}" alt="Game" 
                         onerror="this.style.display='none'">
                    Main Game
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // ANIMASI CARD MUNCUL BERTAHAP
    const cards = document.querySelectorAll('.about-card');
    const features = document.querySelectorAll('.feature-item');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    cards.forEach((card, index) => {
        card.style.transitionDelay = `${index * 0.1}s`;
        observer.observe(card);
    });
    
    features.forEach((feature, index) => {
        feature.style.transitionDelay = `${index * 0.1}s`;
        observer.observe(feature);
    });
    
    // EFEK BOUNCE PADA TOMBOL
    function addBounceEffect(btn) {
        if (btn) {
            btn.addEventListener('click', function(e) {
                this.classList.add('bounce-animation');
                setTimeout(() => this.classList.remove('bounce-animation'), 500);
                
                // Suara klik
                const clickSound = new Audio('https://actions.google.com/sounds/450/click_01.ogg');
                clickSound.play().catch(e => console.log('Sound error:', e));
            });
        }
    }
    
    addBounceEffect(document.getElementById('btnBelajar'));
    addBounceEffect(document.getElementById('btnGame'));
    
    // EFEK KLIK PADA DOCTOR PROFILE
    const doctorProfile = document.querySelector('.doctor-profile');
    if (doctorProfile) {
        doctorProfile.addEventListener('click', function() {
            this.classList.add('bounce-animation');
            setTimeout(() => this.classList.remove('bounce-animation'), 500);
            
            // Suara Dr. Faeza saat diklik
            if (window.speechSynthesis) {
                const utterance = new SpeechSynthesisUtterance("Ayo Hero, kita pelajari rahasia paru-paru sehat!");
                utterance.lang = 'id-ID';
                utterance.rate = 0.9;
                utterance.pitch = 1.2;
                window.speechSynthesis.speak(utterance);
            }
        });
    }
    
    // EFEK HOVER PADA FEATURE ITEM
    document.querySelectorAll('.feature-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // ANIMASI FLOAT PADA HEADER IMAGE
    const headerImg = document.querySelector('.about-header img');
    if (headerImg) {
        headerImg.addEventListener('mouseenter', function() {
            this.style.animation = 'none';
            setTimeout(() => {
                this.style.animation = 'float 0.6s ease-in-out';
            }, 10);
            setTimeout(() => {
                this.style.animation = 'float 3s ease-in-out infinite';
            }, 600);
        });
    }
</script>
@endsection