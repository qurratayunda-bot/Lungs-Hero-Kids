@extends('layouts.app')

@section('content')
<style>
    .game-area {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 30px;
        padding: 30px;
        min-height: 600px;
    }
    
    .drag-item {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 15px 20px;
        margin: 10px;
        border-radius: 15px;
        cursor: grab;
        display: inline-block;
        transition: all 0.3s;
        font-size: 1.2rem;
        user-select: none;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    
    .drag-item:active {
        cursor: grabbing;
    }
    
    .drag-item:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(0,0,0,0.3);
    }
    
    .drop-zone {
        min-height: 250px;
        border: 3px dashed white;
        border-radius: 20px;
        padding: 20px;
        transition: all 0.3s;
        margin-bottom: 20px;
        background: rgba(255,255,255,0.1);
    }
    
    .drop-zone.drag-over {
        border-color: #FFE66D;
        background: rgba(255,255,255,0.25);
        transform: scale(1.02);
    }
    
    .healthy-zone {
        background: rgba(76, 175, 80, 0.2);
    }
    
    .unhealthy-zone {
        background: rgba(244, 67, 54, 0.2);
    }
    
    .dropped-item {
        background: rgba(255,255,255,0.95);
        padding: 8px 15px;
        margin: 8px;
        border-radius: 25px;
        display: inline-block;
        color: #333;
        font-weight: 500;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    
    .dropped-item:hover {
        transform: scale(1.02);
    }
    
    .score-board {
        position: sticky;
        top: 80px;
        background: white;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .feedback {
        position: fixed;
        top: 100px;
        right: 20px;
        z-index: 1000;
        animation: slideIn 0.3s ease;
        max-width: 350px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }
    
    .wrong-counter {
        color: #f44336;
        font-weight: bold;
        font-size: 1.1rem;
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
    
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    
    @keyframes shake {
        0%,100% { transform: translateX(0); }
        25% { transform: translateX(-6px); }
        75% { transform: translateX(6px); }
    }
    
    .shake {
        animation: shake 0.3s ease;
    }
    
    .celebration {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.85);
        z-index: 2000;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }
    
    .celebration-content {
        background: white;
        border-radius: 30px;
        padding: 40px;
        text-align: center;
        animation: bounce 0.5s ease;
        max-width: 90%;
        width: 500px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes bounce {
        0% { transform: scale(0); }
        80% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .confetti {
        position: fixed;
        width: 10px;
        height: 10px;
        pointer-events: none;
        z-index: 3000;
        animation: fall 3s linear forwards;
    }
    
    @keyframes fall {
        to { transform: translateY(100vh) rotate(360deg); opacity: 0; }
    }
    
    /* Dark mode support */
    [data-theme="dark"] .score-board {
        background: #1e1e3a;
        color: #f0f0f0;
    }
    
    [data-theme="dark"] .score-board h2,
    [data-theme="dark"] .score-board p {
        color: #f0f0f0;
    }
    
    [data-theme="dark"] .celebration-content {
        background: #1e1e3a;
        color: #f0f0f0;
    }
    
    [data-theme="dark"] .dropped-item {
        background: #2a2a3a;
        color: #f0f0f0;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .game-area { padding: 20px; }
        .drag-item { padding: 12px 18px; font-size: 1rem; }
        .drop-zone { min-height: 200px; }
    }
    
    @media (max-width: 768px) {
        .game-area { padding: 15px; }
        .drag-item { padding: 10px 15px; font-size: 0.9rem; margin: 8px; }
        .drop-zone { min-height: 160px; padding: 15px; }
        .score-board { position: relative; top: 0; margin-bottom: 20px; }
        .game-header-image { width: 60px; height: 60px; }
        .feedback { max-width: 280px; top: 80px; right: 10px; }
        .feedback .fa-2x { font-size: 1.5rem; }
    }
    
    @media (max-width: 480px) {
        .game-area { padding: 12px; }
        .drag-item { padding: 8px 12px; font-size: 0.8rem; margin: 6px; }
        .drop-zone h4 { font-size: 1rem; }
        .game-header-image { width: 50px; height: 50px; }
        .celebration-content { padding: 25px; }
        .celebration-content h1 { font-size: 1.5rem; }
        .celebration-content h3 { font-size: 1.1rem; }
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <div class="score-board">
                <i class="fas fa-star fa-2x text-warning"></i>
                <h2 class="text-primary" id="score">0</h2>
                <div class="progress mt-2" style="height: 10px;">
                    <div class="progress-bar bg-success" id="progressBar" style="width: 0%"></div>
                </div>
                <p class="mt-2">Item tersisa: <span id="remainingItems"></span></p>
                <p class="mt-1">Benar: <span id="correctCount">0</span></p>
                <p class="wrong-counter">Salah: <span id="wrongCount">0</span> / <span id="maxWrong">3</span></p>
            </div>
        </div>
        <div class="col-md-9">
            <div class="game-area">
                <div class="text-center text-white mb-4">
                    <img src="{{ asset('images/drop.png') }}" class="game-header-image" alt="Drag and Drop Game"
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                    <h2 class="mt-2">Drag & Drop Sehat</h2>
                    <div class="alert mt-2" style="display: inline-block; background: rgba(255,255,255,0.2); border: none; color: white; border-radius: 25px; padding: 8px 20px;">
                        ⚠️ Peringatan: Jika salah, poin akan berkurang 5! Maksimal salah 3 kali!
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="drop-zone healthy-zone text-center" id="healthyZone">
                            <h4><i class="fas fa-smile"></i> Sehat untuk Paru-Paru</h4>
                            <div id="healthyItems" class="min-vh-10"></div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="drop-zone unhealthy-zone text-center" id="unhealthyZone">
                            <h4><i class="fas fa-frown"></i> Tidak Sehat untuk Paru-Paru</h4>
                            <div id="unhealthyItems" class="min-vh-10"></div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4" id="dragItems">
                    <h4 class="text-white">Seret item ini ke kolom yang benar</h4>
                    <div id="itemsContainer" class="d-flex flex-wrap justify-content-center"></div>
                </div>
                
                <div class="text-center mt-4">
                    <button class="btn btn-warning btn-lg" onclick="resetGame()">
                        <i class="fas fa-sync-alt"></i> Mulai Ulang
                    </button>
                    <a href="/games" class="btn btn-primary btn-lg ms-2">
                        <i class="fas fa-gamepad"></i> Pilih Game Lain
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Data items dari backend
const items = @json($healthyItems);
let score = 0;
let remainingItems = items.length;
let correctMatches = 0;
let wrongMatches = 0;
const maxWrong = 3;
let gameActive = true;

// Inisialisasi item dengan properti placed
items.forEach((item, index) => {
    item.placed = false;
    item.originalIndex = index;
});

document.getElementById('remainingItems').innerText = remainingItems;
document.getElementById('correctCount').innerText = correctMatches;
document.getElementById('wrongCount').innerText = wrongMatches;
document.getElementById('maxWrong').innerText = maxWrong;

function renderItems() {
    const container = document.getElementById('itemsContainer');
    container.innerHTML = '';
    items.forEach((item, index) => {
        if(!item.placed && gameActive) {
            const div = document.createElement('div');
            div.className = 'drag-item';
            div.setAttribute('draggable', 'true');
            div.setAttribute('data-index', index);
            div.setAttribute('data-type', item.type);
            div.innerHTML = `${item.icon || '📦'} ${item.name}`;
            div.addEventListener('dragstart', handleDragStart);
            div.addEventListener('dragend', handleDragEnd);
            container.appendChild(div);
        }
    });
}

let draggedItem = null;

function handleDragStart(e) {
    if(!gameActive) {
        e.preventDefault();
        return false;
    }
    draggedItem = this;
    e.dataTransfer.setData('text/plain', '');
    this.style.opacity = '0.5';
}

function handleDragEnd(e) {
    if(draggedItem) draggedItem.style.opacity = '1';
    draggedItem = null;
    document.querySelectorAll('.drop-zone').forEach(zone => {
        zone.classList.remove('drag-over');
    });
}

// Setup drop zones
document.querySelectorAll('.drop-zone').forEach(zone => {
    zone.addEventListener('dragover', (e) => {
        e.preventDefault();
        if(gameActive) zone.classList.add('drag-over');
    });
    
    zone.addEventListener('dragleave', () => {
        zone.classList.remove('drag-over');
    });
    
    zone.addEventListener('drop', (e) => {
        e.preventDefault();
        zone.classList.remove('drag-over');
        
        if(!gameActive || !draggedItem) return;
        
        const index = draggedItem.dataset.index;
        const item = items[index];
        const zoneType = zone.id === 'healthyZone' ? 'healthy' : 'unhealthy';
        
        if(item.placed) return;
        
        const isCorrect = (item.type === zoneType);
        
        if(isCorrect) {
            // BENAR: +10 poin
            score += 10;
            correctMatches++;
            item.placed = true;
            document.getElementById('score').innerText = score;
            document.getElementById('correctCount').innerText = correctMatches;
            
            // Pindahkan item ke zona yang benar
            const targetContainer = zone.id === 'healthyZone' ? 'healthyItems' : 'unhealthyItems';
            const droppedDiv = document.createElement('div');
            droppedDiv.className = 'dropped-item';
            droppedDiv.innerHTML = `${item.icon || '✅'} ${item.name} <i class="fas fa-check-circle text-success"></i>`;
            document.getElementById(targetContainer).appendChild(droppedDiv);
            
            draggedItem.remove();
            remainingItems--;
            document.getElementById('remainingItems').innerText = remainingItems;
            updateProgress();
            showFeedback(true, item.name);
            
            if(window.playSound) window.playSound('correct');
            
            // Animasi confetti untuk setiap jawaban benar
            createConfetti();
            
            if(remainingItems === 0 && gameActive) {
                finishGame(true);
            }
        } else {
            // SALAH: poin BERKURANG 5
            wrongMatches++;
            const penalty = 5;
            score = Math.max(0, score - penalty);
            document.getElementById('score').innerText = score;
            document.getElementById('wrongCount').innerText = wrongMatches;
            showFeedback(false, item.name, penalty);
            
            if(window.playSound) window.playSound('wrong');
            
            // Animasi shake pada item yang salah
            draggedItem.style.animation = 'shake 0.3s ease';
            setTimeout(() => {
                draggedItem.style.animation = '';
                draggedItem.style.opacity = '1';
            }, 500);
            
            // Cek apakah sudah salah 3 kali
            if(wrongMatches >= maxWrong) {
                gameActive = false;
                showGameOver();
                return;
            }
        }
        
        draggedItem = null;
        renderItems();
    });
});

function showFeedback(isCorrect, itemName, penalty = 0) {
    const feedback = document.createElement('div');
    feedback.className = `feedback alert alert-${isCorrect ? 'success' : 'danger'}`;
    
    if(isCorrect) {
        feedback.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x me-2"></i>
                <div>
                    <strong>Hebat!</strong><br>
                    ${itemName} ditempatkan dengan benar!<br>
                    <small>+10 poin</small>
                </div>
            </div>
        `;
    } else {
        feedback.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-times-circle fa-2x me-2"></i>
                <div>
                    <strong>Ups, coba lagi!</strong><br>
                    ${itemName} tidak tepat di sini.<br>
                    <small class="text-danger">-${penalty} poin (Salah: ${wrongMatches}/${maxWrong})</small>
                </div>
            </div>
        `;
    }
    
    document.body.appendChild(feedback);
    
    setTimeout(() => {
        feedback.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => feedback.remove(), 300);
    }, 2000);
}

function showGameOver() {
    const gameOverDiv = document.createElement('div');
    gameOverDiv.className = 'celebration';
    gameOverDiv.innerHTML = `
        <div class="celebration-content">
            <div class="display-1">💀</div>
            <h1 class="text-danger">GAME OVER</h1>
            <h3>Kamu sudah salah 3 kali!</h3>
            <p>Jangan menyerah! Coba lagi ya!</p>
            <div class="mt-3">
                <p><strong>Skor Akhir: <span class="text-primary">${score}</span> poin</strong></p>
                <p>Benar: ${correctMatches} | Salah: ${wrongMatches}</p>
            </div>
            <div class="mt-4">
                <button class="btn btn-warning btn-lg" onclick="location.reload()">
                    <i class="fas fa-redo-alt"></i> Coba Lagi
                </button>
                <a href="/games" class="btn btn-primary btn-lg ms-2">
                    <i class="fas fa-gamepad"></i> Pilih Game Lain
                </a>
            </div>
        </div>
    `;
    document.body.appendChild(gameOverDiv);
    
    if(window.playSound) window.playSound('wrong');
}

function updateProgress() {
    const totalItems = items.length;
    const completedItems = totalItems - remainingItems;
    const percent = (completedItems / totalItems) * 100;
    document.getElementById('progressBar').style.width = `${percent}%`;
}

function createConfetti() {
    for(let i = 0; i < 20; i++) {
        const confetti = document.createElement('div');
        confetti.className = 'confetti';
        confetti.style.left = Math.random() * window.innerWidth + 'px';
        confetti.style.top = '-10px';
        confetti.style.backgroundColor = `hsl(${Math.random() * 360}, 100%, 60%)`;
        confetti.style.width = Math.random() * 10 + 5 + 'px';
        confetti.style.height = Math.random() * 10 + 5 + 'px';
        confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
        document.body.appendChild(confetti);
        
        setTimeout(() => confetti.remove(), 3000);
    }
}

function resetGame() {
    location.reload();
}

async function finishGame(isWin) {
    if(!isWin) return;
    
    gameActive = false;
    
    // Create celebration overlay
    const celebrationDiv = document.createElement('div');
    celebrationDiv.className = 'celebration';
    celebrationDiv.innerHTML = `
        <div class="celebration-content">
            <div class="display-1">🏆</div>
            <h1 class="text-success">SELAMAT!</h1>
            <h3>Kamu Hebat!</h3>
            <p>Kamu berhasil menempatkan semua item dengan benar!</p>
            <div class="mt-3">
                <p><strong>Skor Akhir: <span class="text-primary">${score}</span> poin</strong></p>
                <p>Benar: ${correctMatches} | Salah: ${wrongMatches}</p>
            </div>
            <div class="mt-4">
                <a href="/games" class="btn btn-warning btn-lg me-2">
                    <i class="fas fa-gamepad"></i> Main Game Lain
                </a>
                <a href="/quiz" class="btn btn-success btn-lg">
                    <i class="fas fa-question-circle"></i> Ikuti Quiz
                </a>
            </div>
        </div>
    `;
    document.body.appendChild(celebrationDiv);
    
    // Create many confetti
    for(let i = 0; i < 50; i++) {
        setTimeout(() => createConfetti(), i * 30);
    }
    
    if(window.playSound) window.playSound('complete');
    
    // Save score to server
    try {
        await fetch('/games/save-dragdrop-score', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ score: score })
        });
    } catch(e) {
        console.log('Save score error:', e);
    }
    
    // Close celebration on click outside
    celebrationDiv.addEventListener('click', (e) => {
        if(e.target === celebrationDiv) {
            celebrationDiv.remove();
        }
    });
}

// Initialize game
renderItems();

// Tambahkan style tambahan
const styleSheet = document.createElement('style');
styleSheet.textContent = `
    .drag-item[draggable="true"]:active {
        cursor: grabbing;
    }
`;
document.head.appendChild(styleSheet);
</script>
@endsection