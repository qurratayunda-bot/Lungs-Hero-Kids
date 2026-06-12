@extends('layouts.app')

@section('content')
<style>
    .guru-header {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .guru-header img {
        width: 70px;
        height: 70px;
        object-fit: contain;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    
    .guru-header h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .guru-header p {
        font-size: 1rem;
        opacity: 0.95;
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
    
    .info-card h3 {
        color: #11998e;
        margin-bottom: 15px;
        font-weight: bold;
    }
    
    .symptom-list {
        list-style: none;
        padding-left: 0;
    }
    
    .symptom-list li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .symptom-list li:before {
        content: "⚠️ ";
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
        transform: translateY(-5px);
    }
    
    .tip-image {
        width: 50px;
        height: 50px;
        object-fit: contain;
        margin-bottom: 10px;
    }
    
    .emergency-card {
        background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        color: white;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        animation: pulse-emergency 2s infinite;
    }
    
    @keyframes pulse-emergency {
        0%, 100% { box-shadow: 0 5px 20px rgba(235,51,73,0.4); }
        50% { box-shadow: 0 5px 30px rgba(235,51,73,0.8); }
    }
    
    .emergency-item {
        background: rgba(255,255,255,0.2);
        border-radius: 15px;
        padding: 15px;
        margin: 10px;
        transition: transform 0.3s;
    }
    
    .emergency-item:hover {
        transform: scale(1.05);
    }
    
    .emergency-image {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin-bottom: 10px;
    }
    
    .btn-action {
        margin: 5px;
        padding: 12px 25px;
        border-radius: 30px;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #FF9800 0%, #FFC107 100%);
        border: none;
        color: #333;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
    }
    
    .tips-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }
    
    .tip-card-teacher {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        flex: 1;
        min-width: 150px;
        transition: transform 0.3s;
    }
    
    .tip-card-teacher:hover {
        transform: translateY(-5px);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .guru-header {
            padding: 20px;
        }
        .guru-header h1 {
            font-size: 1.5rem;
        }
        .guru-header p {
            font-size: 0.85rem;
        }
        .guru-header img {
            width: 50px;
            height: 50px;
        }
        .info-card {
            padding: 18px;
        }
        .info-card h3 {
            font-size: 1.2rem;
        }
        .emergency-card h3 {
            font-size: 1rem;
        }
        .btn-action {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
        .tip-card-teacher {
            min-width: 120px;
            padding: 15px;
        }
        .tip-image {
            width: 40px;
            height: 40px;
        }
        .emergency-image {
            width: 45px;
            height: 45px;
        }
    }
    
    @media (max-width: 480px) {
        .guru-header {
            padding: 15px;
        }
        .guru-header h1 {
            font-size: 1.2rem;
        }
        .guru-header img {
            width: 40px;
            height: 40px;
        }
        .info-card {
            padding: 12px;
        }
        .symptom-list li {
            font-size: 0.8rem;
        }
        .tip-card {
            padding: 10px;
        }
        .emergency-card {
            padding: 15px;
        }
        .emergency-item {
            padding: 10px;
            margin: 5px;
        }
        .btn-action {
            display: block;
            width: 100%;
            margin: 8px 0;
            text-align: center;
            justify-content: center;
        }
        .tips-container {
            flex-direction: column;
        }
        .tip-card-teacher {
            min-width: auto;
        }
    }
</style>

<div class="guru-header">
    <img src="{{ asset('images/guru.png') }}" alt="Panduan Guru"
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
    <h1>Panduan untuk Guru</h1>
    <p>Kenali, Cegah, dan Ajarkan Kesehatan Pernapasan pada Siswa</p>
</div>

<div class="container">
    <!-- Tips Mengajarkan Kesehatan Paru-Paru ke Siswa -->
    <div class="info-card">
        <h3 class="text-center mb-4">💡 Tips Mengajarkan Kesehatan Paru-Paru ke Siswa</h3>
        <div class="tips-container">
            <div class="tip-card-teacher">
                <img src="{{ asset('images/main.png') }}" class="tip-image" alt="Gamifikasi"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Gamifikasi</h5>
                <p>Belajar sambil bermain game interaktif</p>
            </div>
            <div class="tip-card-teacher">
                <img src="{{ asset('images/visual.png') }}" class="tip-image" alt="Visual Menarik"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Visual Menarik</h5>
                <p>Gambar dan animasi seru</p>
            </div>
            <div class="tip-card-teacher">
                <img src="{{ asset('images/diskusi.png') }}" class="tip-image" alt="Diskusi Kelompok"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Diskusi Kelompok</h5>
                <p>Berbagi pengetahuan bersama teman</p>
            </div>
            <div class="tip-card-teacher">
                <img src="{{ asset('images/hadiah.png') }}" class="tip-image" alt="Reward System"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h5>Reward System</h5>
                <p>Badge dan penghargaan untuk motivasi</p>
            </div>
        </div>
    </div>
    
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
                    <p>PCV, DPT, dan Influenza</p>
                </div>
                <div class="tip-card">
                    <div>🍼 <strong>ASI Eksklusif</strong></div>
                    <p>Untuk 6 bulan pertama</p>
                </div>
                <div class="tip-card">
                    <div>🥗 <strong>Gizi Seimbang</strong></div>
                    <p>Buah, sayur, protein</p>
                </div>
                <div class="tip-card">
                    <div>🧼 <strong>Cuci Tangan</strong></div>
                    <p>Dengan sabun dan air mengalir</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="info-card">
                <h3>🏥 Kapan Harus ke Dokter?</h3>
                <div class="tip-card" style="background:#ffebee;">
                    <span class="badge bg-danger mb-2">🚨 SEGERA!</span>
                    <p>Jika anak kesulitan bernapas atau bibir membiru</p>
                </div>
                <div class="tip-card" style="background:#fff3e0;">
                    <span class="badge bg-warning mb-2">⚠️ SEGERA!</span>
                    <p>Demam tidak turun selama 3 hari</p>
                </div>
                <div class="tip-card" style="background:#e8f5e9;">
                    <span class="badge bg-info mb-2">📅 Hari yang sama</span>
                    <p>Batuk semakin parah disertai muntah</p>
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
    
    <!-- TANDA BAHAYA YANG MEMERLUKAN UGD -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="emergency-card">
                <h3>🚨 TANDA BAHAYA YANG MEMERLUKAN UGD 🚨</h3>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="emergency-item">
                            <img src="{{ asset('images/sesak.png') }}" class="emergency-image" alt="Sesak Napas"
                                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                            <p><strong>🌬️ Napas sangat sesak</strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="emergency-item">
                            <img src="{{ asset('images/biru.png') }}" class="emergency-image" alt="Bibir Membiru"
                                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                            <p><strong>💙 Bibir atau kuku membiru</strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="emergency-item">
                            <img src="{{ asset('images/bangun.png') }}" class="emergency-image" alt="Sulit Dibangunkan"
                                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                            <p><strong>😴 Siswa sulit dibangunkan</strong></p>
                        </div>
                    </div>
                </div>
                <p class="mt-3"><strong>📞 Segera bawa ke IGD terdekat!</strong></p>
            </div>
        </div>
    </div>
    
    <!-- Tombol Aksi -->
    <div class="text-center mt-4 mb-5">
        <a href="{{ url('/education') }}" class="btn btn-primary btn-lg btn-action">
            <img src="{{ asset('images/edukasi.png') }}" style="width: 25px;" alt="Edukasi"
                 onerror="this.style.display='none'"> 
            📚 Materi Edukasi untuk Siswa
        </a>
        <a href="{{ url('/games') }}" class="btn btn-warning btn-lg btn-action">
            <img src="{{ asset('images/mini-game.png') }}" style="width: 25px;" alt="Game"
                 onerror="this.style.display='none'"> 
            🎮 Ajak Siswa Bermain Game
        </a>
        <a href="{{ url('/quiz') }}" class="btn btn-success btn-lg btn-action">
            <img src="{{ asset('images/quiz.png') }}" style="width: 25px;" alt="Quiz"
                 onerror="this.style.display='none'"> 
            📝 Coba Quiz Bersama
        </a>
    </div>
</div>

<script>
    // Animasi fade in untuk card
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.info-card, .emergency-card, .tip-card-teacher');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `opacity 0.5s ease, transform 0.5s ease`;
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
    
    // Efek suara saat tombol diklik
    const buttons = document.querySelectorAll('.btn-action');
    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            if(window.playSound) {
                window.playSound('click');
            }
        });
    });
    
    // Efek hover tambahan pada tombol
    buttons.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
        });
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
</script>
@endsection