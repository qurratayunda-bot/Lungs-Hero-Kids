@extends('layouts.app')

@section('content')
<style>
    .game-container-virus {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        border-radius: 30px;
        padding: 25px;
        text-align: center;
    }
    
    #gameCanvas {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        display: block;
        margin: 0 auto;
        border-radius: 20px;
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        width: 100%;
        height: auto;
        max-width: 700px;
    }
    
    .game-info-virus {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .game-stat {
        background: rgba(0,0,0,0.7);
        padding: 10px 25px;
        border-radius: 50px;
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        backdrop-filter: blur(5px);
    }
    
    .game-stat .value {
        font-size: 1.5rem;
        font-weight: bold;
    }
    
    .game-instruction {
        background: linear-gradient(135deg, #FFE66D, #FF9800);
        color: #333;
        padding: 10px 20px;
        border-radius: 50px;
        margin-bottom: 20px;
        display: inline-block;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    
    .game-header-image {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    
    .health { color: #ff6b6b; }
    .score { color: #ffe66d; }
    
    @keyframes shake {
        0%,100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .shake {
        animation: shake 0.3s ease;
    }
    
    @keyframes fadeOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-50px); }
    }
    
    .floating-text {
        position: absolute;
        pointer-events: none;
        font-size: 1.5rem;
        font-weight: bold;
        animation: fadeOut 1s ease forwards;
        z-index: 100;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .game-container-virus { padding: 20px; }
        .game-stat { padding: 6px 15px; }
        .game-stat .value { font-size: 1.2rem; }
        .game-instruction { font-size: 0.8rem; padding: 6px 12px; }
        .game-header-image { width: 60px; height: 60px; }
    }
    
    @media (max-width: 480px) {
        .game-container-virus { padding: 15px; }
        .game-info-virus { gap: 15px; }
        .game-stat { padding: 4px 10px; }
        .game-stat i { font-size: 1rem; }
        .game-stat .value { font-size: 1rem; }
        .game-instruction { font-size: 0.7rem; padding: 5px 10px; }
        .game-header-image { width: 50px; height: 50px; }
    }
</style>

<div class="container">
    <div class="game-container-virus">
        <!-- Header dengan gambar -->
        <div class="text-center text-white mb-4">
            <img src="{{ asset('images/lawan.png') }}" class="game-header-image" alt="Lawan Virus Jahat"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <h2 class="mt-2">Lawan Virus Jahat!</h2>
        </div>
        
        <!-- Petunjuk Game yang jelas -->
        <div class="game-instruction">
            <i class="fas fa-hand-pointer"></i> KLIK VIRUS untuk dapat poin! 
            <i class="fas fa-skull-crossbones"></i> HINDARI ASAP!
        </div>
        
        <div class="game-info-virus">
            <div class="game-stat">
                <i class="fas fa-star fa-2x text-warning"></i>
                <span class="value score" id="score">0</span>
                <span>Skor</span>
            </div>
            <div class="game-stat">
                <i class="fas fa-heart fa-2x text-danger"></i>
                <span class="value health" id="lives">3</span>
                <span>Nyawa</span>
            </div>
        </div>
        
        <canvas id="gameCanvas" width="700" height="450"></canvas>
        
        <div class="mt-3">
            <button class="btn btn-warning btn-sm" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i> Mulai Ulang
            </button>
            <a href="/games" class="btn btn-primary btn-sm ms-2">
                <i class="fas fa-gamepad"></i> Pilih Game Lain
            </a>
        </div>
    </div>
</div>

<script>
const canvas = document.getElementById('gameCanvas');
const ctx = canvas.getContext('2d');

let score = 0;
let lives = 3;
let gameRunning = true;
let animationId;

let viruses = [];
let smokes = [];
let floatingTexts = [];

// Emoji untuk virus
const virusTypes = [
    { color: '#9C27B0', points: 10, size: 45, emoji: '🦠', name: 'Bakteri' },
    { color: '#E91E63', points: 15, size: 48, emoji: '😷', name: 'Virus Flu' },
    { color: '#FF5722', points: 20, size: 50, emoji: '🤒', name: 'Virus Demam' },
];

// Create initial objects (disesuaikan dengan ukuran canvas 700x450)
for(let i = 0; i < 5; i++) {
    const virusType = virusTypes[Math.floor(Math.random() * virusTypes.length)];
    viruses.push({
        ...virusType,
        x: Math.random() * (canvas.width - 80) + 40,
        y: Math.random() * (canvas.height - 80) + 40,
        speedX: (Math.random() - 0.5) * 2.5,
        speedY: (Math.random() - 0.5) * 2.5,
    });
}

for(let i = 0; i < 4; i++) {
    smokes.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        size: 40,
        speedX: (Math.random() - 0.5) * 2,
        speedY: (Math.random() - 0.5) * 2,
        emoji: '💨'
    });
}

// Function untuk menampilkan floating text
function showFloatingText(text, x, y, color) {
    floatingTexts.push({ text, x, y, color, life: 1 });
}

canvas.addEventListener('click', (e) => {
    if (!gameRunning) return;
    
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;
    const mouseX = (e.clientX - rect.left) * scaleX;
    const mouseY = (e.clientY - rect.top) * scaleY;
    
    let hit = false;
    
    // Cek klik pada virus
    for(let i = viruses.length - 1; i >= 0; i--) {
        const virus = viruses[i];
        const dx = mouseX - virus.x;
        const dy = mouseY - virus.y;
        const distance = Math.sqrt(dx * dx + dy * dy);
        
        if(distance < virus.size) {
            viruses.splice(i, 1);
            score += virus.points;
            updateUI();
            
            // Tampilkan floating text untuk poin
            showFloatingText(`+${virus.points}`, mouseX, mouseY, '#FFE66D');
            
            // Play sound jika ada
            if(window.playSound) window.playSound('correct');
            
            // Tambah virus baru
            const newVirusType = virusTypes[Math.floor(Math.random() * virusTypes.length)];
            viruses.push({
                ...newVirusType,
                x: Math.random() * (canvas.width - 80) + 40,
                y: Math.random() * (canvas.height - 80) + 40,
                speedX: (Math.random() - 0.5) * 2.5,
                speedY: (Math.random() - 0.5) * 2.5,
            });
            
            hit = true;
            break;
        }
    }
    
    // Jika tidak klik virus, cek apakah klik asap
    if(!hit) {
        for(let i = smokes.length - 1; i >= 0; i--) {
            const smoke = smokes[i];
            const dx = mouseX - smoke.x;
            const dy = mouseY - smoke.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            
            if(distance < smoke.size) {
                smokes.splice(i, 1);
                lives--;
                updateUI();
                
                // Tampilkan floating text untuk kehilangan nyawa
                showFloatingText('-1 ❤️', mouseX, mouseY, '#ff6b6b');
                
                // Efek shake
                canvas.classList.add('shake');
                setTimeout(() => canvas.classList.remove('shake'), 300);
                
                // Play sound jika ada
                if(window.playSound) window.playSound('wrong');
                
                // Cek game over
                if(lives <= 0) {
                    gameOver();
                }
                
                // Tambah asap baru
                smokes.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    size: 40,
                    speedX: (Math.random() - 0.5) * 2,
                    speedY: (Math.random() - 0.5) * 2,
                    emoji: '💨'
                });
                break;
            }
        }
    }
});

function updateUI() {
    document.getElementById('score').innerText = score;
    document.getElementById('lives').innerText = lives;
}

function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Draw viruses
    viruses.forEach(virus => {
        ctx.font = `${virus.size}px Arial`;
        ctx.shadowBlur = 10;
        ctx.shadowColor = virus.color;
        ctx.fillStyle = virus.color;
        ctx.fillText(virus.emoji, virus.x - 18, virus.y + 15);
        ctx.shadowBlur = 0;
        
        // Draw nama virus
        ctx.font = '10px Arial';
        ctx.fillStyle = 'rgba(255,255,255,0.8)';
        ctx.fillText(virus.name, virus.x - 20, virus.y - 8);
        
        // Move virus
        virus.x += virus.speedX;
        virus.y += virus.speedY;
        
        // Bounce on edges
        if(virus.x < 0 || virus.x > canvas.width - 40) virus.speedX *= -1;
        if(virus.y < 0 || virus.y > canvas.height - 40) virus.speedY *= -1;
        
        // Keep in bounds
        virus.x = Math.max(20, Math.min(canvas.width - 40, virus.x));
        virus.y = Math.max(20, Math.min(canvas.height - 40, virus.y));
    });
    
    // Draw smokes
    smokes.forEach(smoke => {
        ctx.font = `${smoke.size}px Arial`;
        ctx.fillStyle = '#9e9e9e';
        ctx.fillText(smoke.emoji, smoke.x - 15, smoke.y + 12);
        
        // Move smoke
        smoke.x += smoke.speedX;
        smoke.y += smoke.speedY;
        
        // Bounce on edges
        if(smoke.x < 0 || smoke.x > canvas.width - 30) smoke.speedX *= -1;
        if(smoke.y < 0 || smoke.y > canvas.height - 30) smoke.speedY *= -1;
        
        // Keep in bounds
        smoke.x = Math.max(15, Math.min(canvas.width - 35, smoke.x));
        smoke.y = Math.max(15, Math.min(canvas.height - 35, smoke.y));
    });
    
    // Draw floating texts
    floatingTexts = floatingTexts.filter(t => t.life > 0);
    floatingTexts.forEach(t => {
        ctx.font = `bold ${24 * t.life}px Arial`;
        ctx.fillStyle = t.color;
        ctx.shadowBlur = 0;
        ctx.fillText(t.text, t.x - 15, t.y - (1 - t.life) * 40);
        t.life -= 0.02;
        t.y -= 2;
    });
    
    if(gameRunning) {
        animationId = requestAnimationFrame(draw);
    }
}

function gameOver() {
    gameRunning = false;
    cancelAnimationFrame(animationId);
    
    // Save score to server
    fetch('/games/save-dragdrop-score', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ score: score })
    }).catch(e => console.log('Save error:', e));
    
    // Draw game over screen
    ctx.fillStyle = 'rgba(0,0,0,0.85)';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = 'white';
    ctx.font = 'bold 32px Arial';
    ctx.textAlign = 'center';
    ctx.fillText('💀 GAME OVER 💀', canvas.width/2, canvas.height/2 - 50);
    ctx.font = '24px Arial';
    ctx.fillStyle = '#FFE66D';
    ctx.fillText(`Skor Akhir: ${score}`, canvas.width/2, canvas.height/2);
    ctx.font = '16px Arial';
    ctx.fillStyle = 'white';
    ctx.fillText('Klik tombol Mulai Ulang untuk bermain lagi', canvas.width/2, canvas.height/2 + 60);
    
    // Play complete sound
    if(window.playSound) window.playSound('complete');
}

// Start the game
draw();
</script>
@endsection