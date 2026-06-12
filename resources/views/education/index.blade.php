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
        transform: translateY(-5px);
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
        font-size: 0.85rem;
        color: #666;
        line-height: 1.4;
        margin-bottom: 15px;
    }
    
    .btn-read {
        display: inline-block;
        margin-top: 5px;
        padding: 8px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 25px;
        text-decoration: none;
        transition: all 0.3s;
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    .btn-read:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        transform: scale(1.05);
        color: white;
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .empty-state img {
        width: 100px;
        margin-bottom: 20px;
        opacity: 0.6;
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
        .btn-read {
            padding: 6px 15px;
            font-size: 0.75rem;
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
        .edu-card h4 {
            font-size: 0.9rem;
        }
        .edu-card p {
            font-size: 0.75rem;
        }
        .btn-read {
            padding: 5px 12px;
            font-size: 0.7rem;
        }
    }
</style>

<div class="edu-header">
    <img src="{{ asset('images/edukasi.png') }}" alt="Edukasi Paru-Paru"
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1>Ayo Belajar Tentang Paru-Paru!</h1>
    <p>Pelajari dengan gambar seru dan teks sederhana</p>
</div>

<div class="container">
    <div class="row">
        @forelse($educations as $edu)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="edu-card">
                <img src="{{ $edu->image }}" class="edu-image" alt="{{ $edu->title }}"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h4>{{ $edu->title }}</h4>
                <p>{{ Str::limit(strip_tags($edu->content), 100) }}</p>
                <a href="{{ url('/education/'.$edu->id) }}" class="btn-read">
                    <i class="fas fa-book-open"></i> Baca Selengkapnya
                </a>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-state">
                <img src="{{ asset('images/edukasi.png') }}" alt="No Data"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                <h3><i class="fas fa-folder-open"></i> Belum Ada Materi</h3>
                <p>Materi edukasi akan segera ditambahkan. Yuk cek lagi nanti!</p>
                <a href="/games" class="btn btn-primary mt-3">
                    <i class="fas fa-gamepad"></i> Coba Main Game Dulu
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>

<script>
// Animasi fade in untuk card saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.edu-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `opacity 0.5s ease, transform 0.5s ease`;
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Efek suara saat tombol diklik
    const buttons = document.querySelectorAll('.btn-read');
    buttons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if(window.playSound) {
                window.playSound('click');
            }
        });
    });
});
</script>
@endsection