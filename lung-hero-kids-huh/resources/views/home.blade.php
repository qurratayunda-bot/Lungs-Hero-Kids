@extends('layouts.app')

@section('content')
<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 50px 30px;
        color: white;
        margin-bottom: 40px;
    }
    
    /* Dr. Faeza Pulmo - LEBIH BESAR DAN MENONJOL */
    .single-character {
        text-align: center;
        padding: 30px;
        background: rgba(255,255,255,0.25);
        border-radius: 80px;
        backdrop-filter: blur(8px);
        display: inline-block;
        width: 100%;
        max-width: 380px;
        margin: 0 auto;
        cursor: pointer;
        transition: transform 0.3s;
        border: 2px solid rgba(255,255,255,0.5);
    }
    
    .single-character:hover {
        transform: scale(1.08);
        background: rgba(255,255,255,0.35);
    }
    
    /* GAMBAR DR. FAEZA - UKURAN LEBIH BESAR */
    .character-image {
        width: 200px;
        height: 200px;
        object-fit: contain;
        margin-bottom: 15px;
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
    }
    
    .character-name {
        font-size: 1.5rem;
        font-weight: bold;
    }
    
    .character-role {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 8px;
    }
    
    .character-quote {
        font-size: 1rem;
        font-style: italic;
        margin-top: 12px;
        padding: 10px 20px;
        background: rgba(255,255,255,0.2);
        border-radius: 40px;
        transition: all 0.3s;
    }
    
    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
    }
    
    .feature-image {
        width: 55px;
        height: 55px;
        object-fit: contain;
        margin-bottom: 10px;
    }
    
    .counter-container {
        background: linear-gradient(135deg, #FF9800, #FFE66D);
        border-radius: 60px;
        padding: 20px;
        text-align: center;
        margin: 30px 0;
    }
    
    .counter-number {
        font-size: 2.2rem;
        font-weight: bold;
        color: white;
    }
    
    .counter-text {
        font-size: 0.95rem;
        color: white;
    }
    
    /* Responsive untuk tablet */
    @media (max-width: 992px) {
        .character-image {
            width: 160px;
            height: 160px;
        }
        .single-character {
            max-width: 340px;
            padding: 25px;
        }
        .character-name {
            font-size: 1.3rem;
        }
        .character-quote {
            font-size: 0.9rem;
        }
    }
    
    /* Responsive untuk mobile */
    @media (max-width: 768px) {
        .hero-section { 
            padding: 30px 20px; 
        }
        .character-image { 
            width: 130px; 
            height: 130px; 
        }
        .single-character {
            max-width: 300px;
            padding: 20px;
        }
        .character-name { 
            font-size: 1.2rem; 
        }
        .character-quote { 
            font-size: 0.85rem; 
        }
        .feature-image { 
            width: 45px; 
            height: 45px; 
        }
        .counter-number { 
            font-size: 1.8rem; 
        }
        .counter-text { 
            font-size: 0.85rem; 
        }
        h1.display-4 {
            font-size: 1.8rem;
        }
        .lead {
            font-size: 1rem;
        }
        .btn {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
    }
    
    /* Responsive untuk mobile kecil */
    @media (max-width: 480px) {
        .character-image { 
            width: 110px; 
            height: 110px; 
        }
        .single-character { 
            padding: 15px;
            max-width: 260px;
        }
        .character-name { 
            font-size: 1rem; 
        }
        .character-quote { 
            font-size: 0.75rem; 
            padding: 6px 12px;
        }
        .btn { 
            padding: 6px 12px; 
            font-size: 0.8rem; 
        }
        .btn img { 
            width: 18px !important; 
        }
        .feature-card h5 { 
            font-size: 0.9rem; 
        }
        .feature-card p { 
            font-size: 0.7rem; 
        }
        .counter-number {
            font-size: 1.5rem;
        }
        .counter-text {
            font-size: 0.7rem;
        }
        h1.display-4 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="hero-section">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h1 class="display-4 fw-bold">
                Yuk Jadi <span class="text-warning">Pahlawan Paru-Paru!</span>
            </h1>
            <p class="lead mt-3">Belajar kesehatan paru-paru bersama Dr. Faeza Pulmo!</p>
            <div class="mt-4">
                <a href="/education" class="btn btn-light btn-lg me-3" id="btnBelajar">
                    <img src="{{ asset('images/edukasi.png') }}" style="width: 25px; margin-right: 8px;" 
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                    Mulai Belajar Dulu
                </a>
                <a href="/games" class="btn btn-warning btn-lg" id="btnGame">
                    <i class="fas fa-play"></i> Langsung Bermain
                </a>
            </div>
        </div>
        <div class="col-md-5 text-center">
            <!-- DR. FAEZA PULMO - LEBIH BESAR DAN MENONJOL -->
            <div class="single-character" id="charDr">
                <img src="{{ asset('images/pulmo.png') }}" class="character-image" alt="Dr. Faeza Pulmo"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
                <div class="character-name">Dr. Faeza Pulmo</div>
                <div class="character-role">Mentor Kesehatan Paru-Paru</div>
                <div class="character-quote" id="doctorQuote">
                    <i class="fas fa-quote-left"></i> Ayo belajar menjaga kesehatan paru-paru! <i class="fas fa-quote-right"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="counter-container">
    <div class="counter-number" id="counterNumber">{{ $totalUsers ?? 0 }}</div>
    <div class="counter-text">
        <i class="fas fa-star-of-life"></i> Anak Indonesia telah menjadi Pahlawan Paru-Paru! 
        <i class="fas fa-star-of-life"></i>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3 col-sm-6">
        <div class="feature-card" onclick="location.href='/education'">
            <img src="{{ asset('images/edukasi.png') }}" class="feature-image"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h5>Materi Edukasi</h5>
            <p class="small">Belajar jadi menyenangkan</p>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="feature-card" onclick="location.href='/games'">
            <img src="{{ asset('images/mini-game.png') }}" class="feature-image"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h5>Mini Games</h5>
            <p class="small">Main sambil belajar</p>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="feature-card" onclick="location.href='/quiz'">
            <img src="{{ asset('images/quiz.png') }}" class="feature-image"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h5>Quiz Interaktif</h5>
            <p class="small">Uji kemampuanmu</p>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="feature-card" onclick="location.href='/badge'">
            <img src="{{ asset('images/reward.png') }}" class="feature-image"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h5>Koleksi Reward</h5>
            <p class="small">Dapatkan penghargaan</p>
        </div>
    </div>
</div>

<script>
    // WEB SPEECH API UNTUK SUARA DR. FAEZA
    // SUARA AKTIF SAAT DIKLIK DAN SAAT LOAD
    
    let speechSynth = window.speechSynthesis;
    let isSpeaking = false;
    let quoteElement = document.getElementById('doctorQuote');
    
    // Kumpulan pesan Dr. Faeza yang lucu dan bervariasi
    const doctorMessages = [
        { text: "Halo Hero! Selamat datang di Lung Hero Kids! Ayo belajar bersama!", quote: "Halo Hero! Selamat datang!" },
        { text: "Ayo jaga kesehatan paru-parumu! Paru-paru yang sehat membuat tubuh kuat!", quote: "Ayo jaga kesehatan paru-parumu!" },
        { text: "Belajar itu menyenangkan, apalagi sambil bermain! Kamu pasti bisa!", quote: "Belajar itu menyenangkan!" },
        { text: "Jangan lupa pakai masker saat di luar rumah ya, Hero!", quote: "Jangan lupa pakai masker ya!" },
        { text: "Olahraga teratur baik untuk kesehatan paru-paru! Ayo bergerak!", quote: "Olahraga teratur itu penting!" },
        { text: "Makan buah dan sayur untuk paru-paru sehat! Apel dan jeruk bagus loh!", quote: "Makan buah dan sayur ya!" },
        { text: "Kamu hebat! Terus semangat belajarnya! Dr. Faeza bangga sama kamu!", quote: "Kamu hebat! Terus semangat!" },
        { text: "Paru-paru itu seperti balon yang mengembang dan mengempis! Menarik bukan?", quote: "Paru-paru seperti balon!" },
        { text: "Bernapas dengan udara bersih itu penting untuk kesehatan paru-paru!", quote: "Udara bersih itu penting!" },
        { text: "Yuk kita jadi Pahlawan Paru-Paru! Bersama kita bisa!", quote: "Yuk jadi Pahlawan Paru-Paru!" },
        { text: "Hayo, siapa yang mau jadi Hero hari ini? Ayo angkat tangan!", quote: "Siapa yang mau jadi Hero?" },
        { text: "Semangat belajar! Dr. Faeza selalu mendukungmu!", quote: "Semangat belajar!" },
        { text: "Cuci tangan pakai sabun sebelum makan ya, Hero!", quote: "Cuci tangan pakai sabun!" },
        { text: "Tidur yang cukup juga baik untuk kesehatan paru-paru loh!", quote: "Tidur yang cukup itu penting!" }
    ];
    
    let msgIndex = 0;
    let hasWelcomed = false;
    
    // Fungsi untuk berbicara dan update quote
    function speakLikeDoctor(text, quoteText) {
        if (speechSynth.speaking) {
            speechSynth.cancel();
        }
        
        // Update kutipan yang tampil di layar
        if (quoteElement && quoteText) {
            quoteElement.innerHTML = `<i class="fas fa-quote-left"></i> ${quoteText} <i class="fas fa-quote-right"></i>`;
        }
        
        let utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'id-ID';
        utterance.rate = 0.9;
        utterance.pitch = 1.3;
        utterance.volume = 1;
        
        // Cari suara yang bagus untuk anak-anak
        const voices = speechSynth.getVoices();
        const childVoice = voices.find(voice => voice.lang.includes('id')) || 
                          voices.find(voice => voice.name.includes('Google')) ||
                          voices.find(voice => voice.lang.includes('en')) ||
                          voices[0];
        if (childVoice) utterance.voice = childVoice;
        
        utterance.onstart = function() {
            isSpeaking = true;
        };
        
        utterance.onend = function() {
            isSpeaking = false;
        };
        
        utterance.onerror = function() {
            isSpeaking = false;
        };
        
        speechSynth.speak(utterance);
    }
    
    // Acak index awal
    msgIndex = Math.floor(Math.random() * doctorMessages.length);
    
    // SUARA OTOMATIS SAAT HALAMAN LOAD (1x)
    setTimeout(() => {
        if (!hasWelcomed && !isSpeaking && doctorMessages[msgIndex]) {
            const msg = doctorMessages[msgIndex % doctorMessages.length];
            speakLikeDoctor(msg.text, msg.quote);
            msgIndex++;
            hasWelcomed = true;
        }
    }, 1500);
    
    // KLIK KARAKTER DR. FAEZA UNTUK SUARA
    const charDr = document.getElementById('charDr');
    if (charDr) {
        charDr.addEventListener('click', () => {
            if (!isSpeaking && doctorMessages[msgIndex % doctorMessages.length]) {
                const msg = doctorMessages[msgIndex % doctorMessages.length];
                speakLikeDoctor(msg.text, msg.quote);
                msgIndex++;
                
                // Animasi bounce untuk feedback visual
                charDr.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    charDr.style.transform = '';
                }, 300);
            }
        });
    }
    
    // COUNTER ANIMATION (JUMLAH USER)
    let count = 0;
    let target = {{ $totalUsers ?? 0 }};
    let counterEl = document.getElementById('counterNumber');
    
    if (counterEl && target > 0) {
        let interval = setInterval(() => {
            if (count >= target) {
                clearInterval(interval);
            } else {
                count += Math.ceil(target / 30);
                if (count > target) count = target;
                counterEl.innerText = count.toLocaleString();
            }
        }, 30);
    }
    
    // SOUND EFFECT UNTUK TOMBOL (CLICK SAJA)
    const btnBelajar = document.getElementById('btnBelajar');
    const btnGame = document.getElementById('btnGame');
    
    function playClickSound() {
        const clickSound = new Audio('https://actions.google.com/sounds/450/click_01.ogg');
        clickSound.play().catch(e => console.log('Sound error:', e));
    }
    
    if (btnBelajar) {
        btnBelajar.addEventListener('click', playClickSound);
    }
    if (btnGame) {
        btnGame.addEventListener('click', playClickSound);
    }
    
    // MEMASTIKAN VOICES LOAD (untuk suara)
    if (speechSynth) {
        speechSynth.onvoiceschanged = () => {
            console.log('Voices loaded for Dr. Faeza');
        };
    }
</script>
@endsection