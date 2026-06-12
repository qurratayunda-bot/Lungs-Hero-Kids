@extends('layouts.app')

@section('content')
<style>
    .parents-header {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border-radius: 30px;
        padding: 50px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .parents-header img {
        width: 80px;
        margin-bottom: 20px;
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
        background: #ffffff;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s;
        height: 100%;
        color: #333;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
    }
    
    .info-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    
    .symptom-list {
        list-style: none;
        padding: 0;
    }
    
    .symptom-list li {
        padding: 10px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        color: #333;
    }
    
    .symptom-list li:before {
        content: "⚠️";
        margin-right: 10px;
    }
    
    .tip-card {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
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
        padding: 30px;
        text-align: center;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(235, 51, 73, 0.4); }
        50% { box-shadow: 0 0 0 15px rgba(235, 51, 73, 0); }
    }
    
    .alert-success {
        border-radius: 20px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .parents-header {
            padding: 30px;
        }
        .parents-header h1 {
            font-size: 1.5rem;
        }
        .parents-header p {
            font-size: 0.85rem;
        }
        .parents-header img {
            width: 60px;
        }
        .info-card {
            padding: 20px;
        }
        .info-icon {
            font-size: 2.5rem;
        }
        .emergency {
            padding: 20px;
        }
        .emergency h3 {
            font-size: 1.2rem;
        }
        .btn-lg {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 480px) {
        .parents-header {
            padding: 20px;
        }
        .parents-header h1 {
            font-size: 1.2rem;
        }
        .info-card {
            padding: 15px;
        }
        .info-icon {
            font-size: 2rem;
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
        .emergency .row {
            flex-direction: column;
        }
        .emergency .col-md-4 {
            margin-bottom: 10px;
        }
        .btn-lg {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
    }
</style>

<div class="parents-header">
    <img src="{{ asset('images/ortu.png') }}" alt="Panduan Orang Tua" 
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1>Panduan untuk Orang Tua</h1>
    <p class="lead">Kenali, Cegah, dan Tangani Penyakit Pernapasan pada Anak</p>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="info-card">
                <div class="info-icon">🫁</div>
                <h3>Apa itu Bronkopneumonia?</h3>
                <p>Bronkopneumonia adalah infeksi pada paru-paru yang menyebabkan peradangan pada bronkus (saluran udara) dan jaringan paru-paru di sekitarnya. Kondisi ini sering terjadi pada anak-anak karena sistem imun yang belum sempurna.</p>
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Perhatian!</strong> Bronkopneumonia bisa berbahaya pada anak-anak jika tidak segera ditangani.
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="info-card">
                <div class="info-icon">📋</div>
                <h3>Gejala Awal yang Perlu Diwaspadai</h3>
                <ul class="symptom-list">
                    <li><strong>Demam tinggi</strong> (di atas 38.5°C) yang tidak turun</li>
                    <li><strong>Batuk berdahak</strong> atau batuk kering terus-menerus</li>
                    <li><strong>Sesak napas</strong> atau napas menjadi cepat</li>
                    <li><strong>Anak terlihat lemas</strong> dan tidak bersemangat</li>
                    <li><strong>Kehilangan nafsu makan</strong> dan malas minum</li>
                    <li><strong>Nyeri dada</strong> saat bernapas atau batuk</li>
                    <li><strong>Bibir atau kuku membiru</strong> (tanda kekurangan oksigen)</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="info-card">
                <div class="info-icon">🛡️</div>
                <h3>Cara Pencegahan</h3>
                <div class="tip-card">
                    <i class="fas fa-syringe fa-2x text-primary"></i>
                    <p class="mt-2"><strong>Vaksinasi Lengkap</strong><br>PCV, DPT, dan Influenza</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-hand-holding-heart fa-2x text-primary"></i>
                    <p class="mt-2"><strong>ASI Eksklusif</strong><br>Untuk 6 bulan pertama</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-apple-alt fa-2x text-primary"></i>
                    <p class="mt-2"><strong>Gizi Seimbang</strong><br>Buah, sayur, protein</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-hand-holding-water fa-2x text-primary"></i>
                    <p class="mt-2"><strong>Cuci Tangan</strong><br>Dengan sabun dan air mengalir</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="info-card">
                <div class="info-icon">🏥</div>
                <h3>Kapan Harus ke Dokter?</h3>
                <div class="tip-card" style="background: #ffebee;">
                    <span class="badge bg-danger mb-2">🚨 SEGERA!</span>
                    <p>Jika anak kesulitan bernapas atau bibir membiru</p>
                </div>
                <div class="tip-card" style="background: #fff3e0;">
                    <span class="badge bg-warning mb-2">⚠️ SEGERA!</span>
                    <p>Demam tidak turun selama 3 hari meskipun sudah diberi obat</p>
                </div>
                <div class="tip-card" style="background: #e8f5e9;">
                    <span class="badge bg-info mb-2">📅 Hari yang sama</span>
                    <p>Batuk semakin parah disertai muntah</p>
                </div>
                <div class="tip-card" style="background: #e3f2fd;">
                    <span class="badge bg-primary mb-2">👀 Perhatikan</span>
                    <p>Anak menjadi lebih rewel atau tidak responsif</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="info-card">
                <div class="info-icon">🏠</div>
                <h3>Tips Perawatan di Rumah</h3>
                <div class="tip-card">
                    <i class="fas fa-tint fa-2x text-info"></i>
                    <p><strong>Berikan banyak minum</strong><br>Air hangat atau air putih</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-bed fa-2x text-info"></i>
                    <p><strong>Istirahat yang cukup</strong><br>Tidur minimal 8-10 jam</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-wind fa-2x text-info"></i>
                    <p><strong>Sirkulasi udara baik</strong><br>Buka jendela, jaga kelembaban</p>
                </div>
                <div class="tip-card">
                    <i class="fas fa-hand-sparkles fa-2x text-info"></i>
                    <p><strong>Hindari paparan asap</strong><br>Rokok, polusi, debu</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 mb-4">
            <div class="emergency">
                <i class="fas fa-ambulance fa-3x"></i>
                <i class="fas fa-heartbeat fa-3x mx-2"></i>
                <i class="fas fa-hospital fa-3x"></i>
                <h3 class="mt-2">🚨 Tanda Bahaya yang Memerlukan UGD 🚨</h3>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <p><i class="fas fa-lungs"></i> 🌬️ Napas sangat sesak</p>
                    </div>
                    <div class="col-md-4">
                        <p><i class="fas fa-tint"></i> 💙 Bibir/kuku membiru</p>
                    </div>
                    <div class="col-md-4">
                        <p><i class="fas fa-bed"></i> 😴 Anak sulit dibangunkan</p>
                    </div>
                </div>
                <div class="alert alert-danger mt-3" style="background: rgba(255,255,255,0.2); border: none; color: white;">
                    <i class="fas fa-phone-alt"></i> <strong>Segera bawa ke IGD terdekat atau hubungi 119!</strong>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-12 text-center">
            <div class="alert alert-success" style="border-radius: 20px;">
                <i class="fas fa-heartbeat fa-2x"></i>
                <h5 class="mt-2"><strong>Ingat!</strong> Pencegahan lebih baik daripada pengobatan.</h5>
                <p>Ajarkan anak kebiasaan sehat sejak dini bersama Lung Hero Kids!</p>
            </div>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
                <a href="/education" class="btn btn-success btn-lg">
                    <i class="fas fa-child"></i> Ajak Anak Belajar
                </a>
                <a href="/games" class="btn btn-primary btn-lg">
                    <i class="fas fa-gamepad"></i> Main Game Bersama
                </a>
                <a href="/quiz" class="btn btn-info btn-lg">
                    <i class="fas fa-question-circle"></i> Coba Quiz
                </a>
            </div>
        </div>
    </div>
    
    <!-- Sumber Informasi -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="text-center">
                <hr>
                <p class="text-muted small">
                    <i class="fas fa-book-open"></i> Sumber: Kementerian Kesehatan RI, IDAI (Ikatan Dokter Anak Indonesia), WHO
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    // Add animation to cards
    document.querySelectorAll('.info-card, .tip-card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Add bounce effect on emergency section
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
</script>
@endsection