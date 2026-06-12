@extends('layouts.app')

@section('content')
<style>
    .edu-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .edu-header img {
        width: 60px;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .edu-header h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .edu-header p {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .edu-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
        text-align: center;
    }
    
    .edu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .edu-image {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    
    .edu-card:hover .edu-image {
        transform: scale(1.05);
    }
    
    .edu-card h4 {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 10px;
        color: #333;
    }
    
    .edu-card p {
        font-size: 0.9rem;
        line-height: 1.5;
        color: #666;
    }
    
    .badge-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 8px 15px;
        border-radius: 25px;
        font-size: 0.8rem;
        color: white;
        display: inline-block;
    }
    
    /* Modal Styles */
    .modal-content {
        border-radius: 20px;
        overflow: hidden;
    }
    
    .materi-content {
        font-size: 1rem;
        line-height: 1.8;
        color: #333;
    }
    
    .modal-footer .btn {
        border-radius: 25px;
        padding: 8px 20px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .edu-header { 
            padding: 20px; 
        }
        .edu-header h1 { 
            font-size: 1.5rem; 
        }
        .edu-header p {
            font-size: 0.85rem;
        }
        .edu-header img {
            width: 45px;
        }
        .edu-card { 
            padding: 15px; 
        }
        .edu-image { 
            width: 60px;
            height: 60px;
        }
        .edu-card h4 {
            font-size: 1rem;
        }
        .edu-card p {
            font-size: 0.8rem;
        }
        .badge-primary {
            padding: 5px 12px;
            font-size: 0.7rem;
        }
        .materi-content {
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 480px) {
        .edu-header {
            padding: 15px;
        }
        .edu-header h1 {
            font-size: 1.2rem;
        }
        .edu-image {
            width: 50px;
            height: 50px;
        }
        .edu-card {
            padding: 12px;
        }
        .edu-card h4 {
            font-size: 0.9rem;
        }
        .materi-content {
            font-size: 0.85rem;
        }
    }
</style>

<div class="edu-header">
    <img src="{{ asset('images/edukasi.png') }}" alt="Edukasi" 
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1 class="display-5">Ayo Belajar Tentang Paru-Paru</h1>
    <p>Pelajari dengan gambar seru dan teks sederhana</p>
</div>

<div class="container">
    <div class="row">
        @foreach($educations as $edu)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="edu-card" onclick="showEducation({{ $edu->id }})">
                <img src="{{ $edu->image }}" class="edu-image" alt="{{ $edu->title }}"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h4>{{ $edu->title }}</h4>
                <p>{{ Str::limit($edu->content, 80) }}</p>
                <div class="mt-2">
                    <span class="badge-primary">
                        <i class="fas fa-book-open"></i> Baca Selengkapnya
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal untuk membaca materi -->
<div class="modal fade" id="educationModal" tabindex="-1" aria-labelledby="educationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-lungs"></i> Memuat Materi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading</span>
                    </div>
                    <p class="mt-3">Memuat materi pembelajaran</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi untuk menampilkan materi
function showEducation(id) {
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');
    
    // Tampilkan loading
    modalTitle.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat Materi';
    modalContent.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading</span>
            </div>
            <p class="mt-3">Sedang mengambil materi</p>
        </div>
    `;
    
    // Buka modal
    const modal = new bootstrap.Modal(document.getElementById('educationModal'));
    modal.show();
    
    // Fetch data dari API
    fetch(`/education/${id}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        // Update modal dengan data
        modalTitle.innerHTML = `<i class="fas fa-lungs"></i> ${data.title}`;
        modalContent.innerHTML = `
            <div class="text-center mb-4">
                <img src="${data.image}" class="img-fluid rounded" style="max-height: 250px; object-fit: contain;" 
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            </div>
            <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle"></i> 
                <strong>Materi untuk Anak Usia TK - SD</strong>
                <br>
                Yuk belajar dengan seru bersama Dr. Faeza Pulmo
            </div>
            <div class="materi-content">
                ${data.content}
            </div>
            <div class="alert alert-success mt-4">
                <i class="fas fa-lightbulb"></i> 
                <strong>Tahukah kamu</strong><br>
                ${getFunFact(data.title)}
            </div>
            <div class="text-center mt-4">
                <button class="btn btn-primary me-2" onclick="window.location.href='/quiz'">
                    <img src="{{ asset('images/quiz.png') }}" style="width: 20px; margin-right: 8px;" 
                         onerror="this.style.display='none'">
                    Ikuti Quiz Sekarang
                </button>
                <button class="btn btn-success" onclick="window.location.href='/games'">
                    <img src="{{ asset('images/mini-game.png') }}" style="width: 20px; margin-right: 8px;" 
                         onerror="this.style.display='none'">
                    Main Game
                </button>
            </div>
        `;
        
        // Mainkan suara
        if (window.playSound) {
            window.playSound('click');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        modalTitle.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Gagal Memuat';
        modalContent.innerHTML = `
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                <h5>Gagal memuat materi</h5>
                <p>Terjadi kesalahan saat mengambil data. Silakan coba lagi.</p>
                <button class="btn btn-primary mt-2" onclick="location.reload()">
                    <i class="fas fa-sync-alt"></i> Muat Ulang Halaman
                </button>
            </div>
        `;
    });
}

// Fungsi untuk mendapatkan fun fact berdasarkan judul
function getFunFact(title) {
    const facts = {
        'Apa itu Paru-paru': 'Paru-paru orang dewasa bisa menampung sekitar 5-6 liter udara. Itu sebesar 2-3 botol air mineral',
        'Bagaimana Cara Bernapas': 'Setiap hari kita bernapas sekitar 20.000 kali. Seperti menekan tombol ribuan kali dalam sehari',
        'Makanan Sehat untuk Paru-Paru': 'Buah apel, jeruk, dan tomat mengandung antioksidan yang membantu menjaga fungsi paru-paru',
        'Kenapa Harus Pakai Masker': 'Masker bisa melindungi kita dari virus dan debu. Pakai masker saat di tempat ramai ya',
        'Olahraga untuk Paru-Paru Sehat': 'Olahraga seperti lari, renang, dan bersepeda membuat paru-paru lebih kuat dan sehat',
        'Bahaya Asap Rokok': 'Asap rokok mengandung ribuan bahan kimia berbahaya. Jauhi asap rokok demi paru-paru sehat'
    };
    
    for(let key in facts) {
        if(title.includes(key)) {
            return facts[key];
        }
    }
    return 'Menjaga kesehatan paru-paru itu penting. Terus belajar dan jaga kesehatan ya Hero';
}

// Animasi fade in untuk card saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.edu-card');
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

// Efek suara saat klik card
document.querySelectorAll('.edu-card').forEach(card => {
    card.addEventListener('click', (e) => {
        if(window.playSound) {
            window.playSound('click');
        }
    });
    
    // Efek hover tambahan
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px)';
    });
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
</script>
@endsection