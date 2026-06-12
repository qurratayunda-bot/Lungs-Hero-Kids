@extends('layouts.app')

@section('content')
<style>
    .parents-header {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .parents-header img {
        width: 60px;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .parents-header h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .parents-header p {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .info-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        transition: transform 0.3s;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
    }
    
    .symptom-list {
        list-style: none;
        padding-left: 0;
    }
    
    .symptom-list li {
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
    }
    
    .symptom-list li:before {
        content: "⚠️";
        margin-right: 10px;
    }
    
    .tip-card {
        background: #f0f7ff;
        border-radius: 15px;
        padding: 15px;
        text-align: center;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    
    .tip-card:hover {
        transform: translateY(-3px);
    }
    
    .emergency {
        background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        color: white;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        margin-top: 20px;
    }
    
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 30px;
        font-weight: bold;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .btn-action img {
        width: 20px;
        height: 20px;
        object-fit: contain;
    }
    
    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .parents-header {
            padding: 20px;
        }
        .parents-header h1 {
            font-size: 1.5rem;
        }
        .parents-header p {
            font-size: 0.85rem;
        }
        .parents-header img {
            width: 45px;
        }
        .info-card {
            padding: 20px;
        }
        .info-card h3 {
            font-size: 1.2rem;
        }
        .emergency {
            padding: 20px;
        }
        .btn-action {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
        .btn-action img {
            width: 18px;
            height: 18px;
        }
    }
    
    @media (max-width: 576px) {
        .info-card {
            padding: 15px;
        }
        .info-card h3 {
            font-size: 1.1rem;
        }
        .tip-card {
            padding: 10px;
        }
        .tip-card p {
            font-size: 0.8rem;
        }
        .symptom-list li {
            font-size: 0.85rem;
        }
        .btn-action {
            display: block;
            width: 100%;
            margin: 5px 0;
            text-align: center;
            justify-content: center;
        }
        .btn-action.ms-2 {
            margin-left: 0 !important;
        }
    }
</style>

<div class="parents-header">
    <img src="{{ asset('images/ortu.png') }}" alt="Panduan Orang Tua" 
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1 class="display-5">📖 Panduan untuk Orang Tua</h1>
    <p>Kenali, Cegah, dan Tangani Penyakit Pernapasan pada Anak</p>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="info-card">
                <h3>🫁 Apa itu Bronkopneumonia?</h3>
                <p>Bronkopneumonia adalah infeksi pada paru-paru yang menyebabkan peradangan pada bronkus (saluran udara) dan jaringan paru-paru di sekitarnya. Kondisi ini sering terjadi pada anak-anak karena sistem imun yang belum sempurna.</p>
                <div class="alert alert-warning mt-3">
                    <strong>⚠️ Perhatian!</strong> Bronkopneumonia bisa berbahaya pada anak-anak jika tidak segera ditangani.
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="info-card">
                <h3>📋 Gejala Awal yang Perlu Diwaspadai</h3>
                <ul class="symptom-list">
                    <li>🤒 Demam tinggi (di atas 38.5°C)</li>
                    <li>😮‍💨 Batuk berdahak atau batuk kering terus-menerus</li>
                    <li>💨 Sesak napas atau napas menjadi cepat</li>
                    <li>😴 Anak terlihat lemas dan tidak bersemangat</li>
                    <li>🍽️ Kehilangan nafsu makan</li>
                    <li>🫁 Nyeri dada saat bernapas atau batuk</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="info-card">
                <h3>🛡️ Cara Pencegahan</h3>
                <div class="tip-card">
                    <div>💉 <strong>Vaksinasi Lengkap</strong></div>
                    <p class="mb-0">PCV, DPT, dan Influenza</p>
                </div>
                <div class="tip-card">
                    <div>🍼 <strong>ASI Eksklusif</strong></div>
                    <p class="mb-0">Untuk 6 bulan pertama</p>
                </div>
                <div class="tip-card">
                    <div>🥗 <strong>Gizi Seimbang</strong></div>
                    <p class="mb-0">Buah, sayur, protein</p>
                </div>
                <div class="tip-card">
                    <div>🧼 <strong>Cuci Tangan</strong></div>
                    <p class="mb-0">Dengan sabun dan air mengalir</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="info-card">
                <h3>🏥 Kapan Harus ke Dokter?</h3>
                <div class="tip-card" style="background:#ffebee;">
                    <span class="badge bg-danger mb-2">🚨 SEGERA</span>
                    <p class="mb-0">Jika anak kesulitan bernapas atau bibir membiru</p>
                </div>
                <div class="tip-card" style="background:#fff3e0;">
                    <span class="badge bg-warning mb-2">⚠️ SEGERA</span>
                    <p class="mb-0">Demam tidak turun selama 3 hari</p>
                </div>
                <div class="tip-card" style="background:#e8f5e9;">
                    <span class="badge bg-info mb-2">📅 Hari yang sama</span>
                    <p class="mb-0">Batuk semakin parah disertai muntah</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="info-card">
                <h3>🏠 Tips Perawatan di Rumah</h3>
                <div class="tip-card">
                    <div>💧 <strong>Banyak minum air hangat</strong></div>
                </div>
                <div class="tip-card">
                    <div>😴 <strong>Istirahat yang cukup</strong></div>
                </div>
                <div class="tip-card">
                    <div>🌬️ <strong>Sirkulasi udara baik</strong></div>
                </div>
                <div class="tip-card">
                    <div>🚭 <strong>Hindari asap rokok</strong></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Emergency Section -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="emergency">
                <h3>🚨 TANDA BAHAYA YANG MEMERLUKAN UGD 🚨</h3>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <p>🌬️ Napas sangat sesak</p>
                    </div>
                    <div class="col-md-4">
                        <p>💙 Bibir atau kuku membiru</p>
                    </div>
                    <div class="col-md-4">
                        <p>😴 Anak sulit dibangunkan</p>
                    </div>
                </div>
                <div class="alert alert-danger mt-3" style="background: rgba(255,255,255,0.2); border: none; color: white;">
                    <strong>📞 Segera bawa ke IGD terdekat atau hubungi 119</strong>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Informasi Penutup -->
    <div class="row mt-3">
        <div class="col-12 text-center">
            <div class="alert alert-success" style="border-radius: 20px;">
                <h5><strong>💡 Ingat!</strong> Pencegahan lebih baik daripada pengobatan</h5>
                <p>Ajarkan anak kebiasaan sehat sejak dini bersama Lung Hero Kids</p>
            </div>
        </div>
    </div>
    
    <!-- Tombol Aksi dengan Emoji -->
    <div class="text-center mt-4 mb-5">
        <a href="/games" class="btn btn-warning btn-action">
            <img src="{{ asset('images/mini-game.png') }}" alt="Game" 
                 onerror="this.style.display='none'"> 🎮 Main Game Bersama
        </a>
        <a href="/quiz" class="btn btn-success btn-action ms-2">
            <img src="{{ asset('images/quiz.png') }}" alt="Quiz" 
                 onerror="this.style.display='none'"> 📝 Coba Quiz
        </a>
        <a href="/education" class="btn btn-primary btn-action ms-2">
            <img src="{{ asset('images/edukasi.png') }}" alt="Edukasi" 
                 onerror="this.style.display='none'"> 📚 Ajak Anak Belajar
        </a>
    </div>
    
    <!-- Sumber Informasi -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="text-center">
                <hr>
                <p class="text-muted small">📌 Sumber: Kementerian Kesehatan RI, IDAI (Ikatan Dokter Anak Indonesia), WHO</p>
            </div>
        </div>
    </div>
</div>

<script>
    // Animasi fade in untuk cards
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.info-card, .tip-card');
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
    
    // Efek hover pada emergency section
    const emergencySection = document.querySelector('.emergency');
    if (emergencySection) {
        emergencySection.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.3s';
        });
        emergencySection.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }
    
    // Efek suara pada tombol
    document.querySelectorAll('.btn-action').forEach(btn => {
        btn.addEventListener('click', () => {
            if(window.playSound) window.playSound('click');
        });
    });
    
    // Animasi float untuk header
    const headerImg = document.querySelector('.parents-header img');
    if(headerImg) {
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