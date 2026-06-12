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
    .about-logo {
        width: 100px;
        height: 100px;
        object-fit: contain;
        margin-bottom: 20px;
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%,100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .doctor-profile {
        background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1));
        border-radius: 60px;
        padding: 35px;
        display: inline-block;
        width: 100%;
        max-width: 550px;
        margin: 0 auto;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,255,255,0.3);
        transition: transform 0.3s;
    }
    .doctor-profile:hover {
        transform: scale(1.02);
    }
    .doctor-image {
        width: 220px;
        height: 220px;
        object-fit: contain;
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    .doctor-name {
        font-size: 1.8rem;
        font-weight: bold;
        background: linear-gradient(135deg, #FFE66D, #FF9800);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .doctor-role {
        font-size: 1.2rem;
        opacity: 0.95;
        margin-bottom: 15px;
        letter-spacing: 2px;
        color: #FFE66D;
    }
    .doctor-description {
        font-size: 1rem;
        line-height: 1.6;
        margin: 15px 0;
        text-align: center;
    }
    .doctor-quote {
        font-size: 1.1rem;
        font-style: italic;
        padding: 12px 25px;
        background: rgba(255,255,255,0.25);
        border-radius: 40px;
        display: inline-block;
        margin-top: 10px;
    }
    .about-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .about-card:hover {
        transform: translateY(-5px);
    }
    .feature-icon {
        width: 55px;
        height: 55px;
        object-fit: contain;
        margin-bottom: 10px;
        transition: transform 0.3s;
        cursor: pointer;
    }
    .feature-icon:hover {
        transform: scale(1.1);
    }
    .feature-item {
        cursor: pointer;
        padding: 10px;
        border-radius: 15px;
        transition: all 0.3s;
    }
    .feature-item:hover {
        background: rgba(102,126,234,0.1);
    }
    
    /* Responsive untuk tablet */
    @media (max-width: 992px) {
        .doctor-image {
            width: 180px;
            height: 180px;
        }
        .doctor-profile {
            max-width: 480px;
        }
        .doctor-name {
            font-size: 1.5rem;
        }
    }
    
    /* Responsive untuk mobile */
    @media (max-width: 768px) {
        .about-header { 
            padding: 25px; 
        }
        .about-logo { 
            width: 70px; 
            height: 70px; 
        }
        .doctor-image { 
            width: 150px; 
            height: 150px; 
        }
        .doctor-name { 
            font-size: 1.3rem; 
        }
        .doctor-description { 
            font-size: 0.9rem; 
        }
        .doctor-role {
            font-size: 1rem;
        }
        .doctor-quote {
            font-size: 0.9rem;
            padding: 8px 18px;
        }
        .about-card h3 {
            font-size: 1.2rem;
        }
        .about-card p {
            font-size: 0.9rem;
        }
        .btn {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
        .btn img {
            width: 20px !important;
        }
        .feature-icon {
            width: 45px;
            height: 45px;
        }
        .feature-item p {
            font-size: 0.8rem;
        }
    }
    
    /* Responsive untuk mobile kecil */
    @media (max-width: 480px) {
        .doctor-image { 
            width: 120px; 
            height: 120px; 
        }
        .doctor-name { 
            font-size: 1.1rem; 
        }
        .doctor-role {
            font-size: 0.85rem;
        }
        .doctor-description { 
            font-size: 0.8rem; 
        }
        .doctor-quote {
            font-size: 0.75rem;
            padding: 6px 12px;
        }
        .feature-icon {
            width: 40px;
            height: 40px;
        }
        .feature-item p {
            font-size: 0.7rem;
        }
        .about-card {
            padding: 15px;
        }
        .btn {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        .btn img {
            width: 16px !important;
        }
    }
</style>

<div class="about-header">
    <img src="{{ asset('images/about.png') }}" class="about-logo" alt="Logo Lung Hero Kids"
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
    <h1 class="display-5">Tentang Lung Hero Kids</h1>
    <p>Belajar, Bermain, Menjadi Pahlawan Paru-Paru Sejak Dini</p>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <!-- Profil Dr. Faeza Pulmo -->
            <div class="about-card text-center">
                <div class="doctor-profile">
                    <img src="{{ asset('images/pulmo.png') }}" class="doctor-image" alt="Dr. Faeza Pulmo"
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
                    <div class="doctor-name">Dr. Faeza Pulmo</div>
                    <div class="doctor-role">🌟 Mentor Kesehatan Paru-Paru 🌟</div>
                    <div class="doctor-description">
                        Dr. Faeza Pulmo adalah dokter spesialis paru anak yang membimbing para Hero dalam memahami cara kerja paru-paru, menjaga kesehatan pernapasan, dan menyelesaikan berbagai misi kesehatan.
                    </div>
                    <div class="doctor-quote">
                        <i class="fas fa-quote-left"></i> Ayo Hero, kita pelajari rahasia paru-paru sehat! <i class="fas fa-quote-right"></i>
                    </div>
                </div>
            </div>
            
            <div class="about-card">
                <h3>📚 Apa itu Lung Hero Kids?</h3>
                <p>Lung Hero Kids adalah website edukasi kesehatan berbasis game interaktif untuk anak-anak usia TK hingga SD awal. Website ini membantu anak-anak belajar menjaga kesehatan paru-paru dengan cara yang menyenangkan bersama Dr. Faeza Pulmo!</p>
            </div>
            
            <div class="about-card">
                <h3>⭐ Fitur Unggulan ⭐</h3>
                <div class="row text-center">
                    <div class="col-md-3 col-sm-6 mb-3 feature-item" onclick="checkAuthAndRedirect('/education')">
                        <img src="{{ asset('images/edukasi.png') }}" class="feature-icon" alt="Edukasi"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <p><strong>Materi Edukasi</strong></p>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3 feature-item" onclick="checkAuthAndRedirect('/games')">
                        <img src="{{ asset('images/mini-game.png') }}" class="feature-icon" alt="Mini Games"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <p><strong>Mini Games</strong></p>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3 feature-item" onclick="checkAuthAndRedirect('/quiz')">
                        <img src="{{ asset('images/quiz.png') }}" class="feature-icon" alt="Quiz"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <p><strong>Quiz Interaktif</strong></p>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3 feature-item" onclick="checkAuthAndRedirect('/badge')">
                        <img src="{{ asset('images/reward.png') }}" class="feature-icon" alt="Reward"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <p><strong>Koleksi Reward</strong></p>
                    </div>
                </div>
            </div>
            
            <div class="about-card">
                <h3>🎯 Visi & Misi</h3>
                <p><strong>Visi:</strong> Menjadi platform edukasi kesehatan nomor 1 untuk anak-anak di Indonesia.</p>
                <p><strong>Misi:</strong> Membantu anak-anak belajar menjaga kesehatan paru-paru dengan metode bermain interaktif.</p>
            </div>
            
            <div class="about-card">
                <h3>🌍 SDGs yang Didukung</h3>
                <p><strong>SDG 3: Good Health and Well-being</strong> - Meningkatkan kesadaran kesehatan anak dan pencegahan penyakit pernapasan.</p>
            </div>
            
            <div class="about-card">
                <h3>👥 Tentang Pengembang</h3>
                <p>Dikembangkan dengan ❤️ untuk anak-anak Indonesia agar lebih sadar akan pentingnya kesehatan paru-paru sejak dini.</p>
            </div>
            
            <div class="text-center mt-4 mb-5">
                <a href="/education" class="btn btn-primary btn-lg me-2" onclick="checkAuthAndRedirectEvent(event, '/education')">
                    <img src="{{ asset('images/edukasi.png') }}" style="width: 25px; margin-right: 8px;" 
                         onerror="this.style.display='none'"> 
                    Mulai Belajar
                </a>
                <a href="/games" class="btn btn-success btn-lg" onclick="checkAuthAndRedirectEvent(event, '/games')">
                    <img src="{{ asset('images/mini-game.png') }}" style="width: 25px; margin-right: 8px;" 
                         onerror="this.style.display='none'"> 
                    Main Game
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function checkAuthAndRedirect(url) {
    @auth
        window.location.href = url;
    @else
        if(confirm('Anda belum login. Silakan login atau daftar terlebih dahulu untuk mengakses fitur ini.')) {
            window.location.href = '/login';
        }
    @endauth
}

function checkAuthAndRedirectEvent(event, url) {
    event.preventDefault();
    @auth
        window.location.href = url;
    @else
        if(confirm('Anda belum login. Silakan login atau daftar terlebih dahulu untuk mengakses fitur ini.')) {
            window.location.href = '/login';
        }
    @endauth
}

// Animasi fade-in saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.about-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `all 0.5s ease-out ${index * 0.1}s`;
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    });
});

// Efek bounce pada tombol saat diklik
const buttons = document.querySelectorAll('.btn');
buttons.forEach(btn => {
    btn.addEventListener('click', function(e) {
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});

// Suara saat mengklik karakter Dr. Faeza
const doctorProfile = document.querySelector('.doctor-profile');
if (doctorProfile) {
    doctorProfile.addEventListener('click', function() {
        if (window.speechSynthesis) {
            const utterance = new SpeechSynthesisUtterance("Ayo Hero, kita pelajari rahasia paru-paru sehat!");
            utterance.lang = 'id-ID';
            utterance.rate = 0.9;
            utterance.pitch = 1.2;
            window.speechSynthesis.speak(utterance);
        }
    });
}
</script>
@endsection