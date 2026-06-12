@extends('layouts.app')

@section('content')
<style>
    .puzzle-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
    }
    .puzzle-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        max-width: 400px;
        margin: 0 auto;
    }
    .puzzle-piece {
        aspect-ratio: 1;
        background-size: 200% 200%;
        cursor: pointer;
        border: 3px solid white;
        border-radius: 15px;
        transition: all 0.3s;
    }
    .puzzle-piece:hover {
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .puzzle-piece.empty {
        background: rgba(255,255,255,0.2);
        border: 3px dashed white;
    }
    .help-buttons {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin: 20px 0;
        flex-wrap: wrap;
    }
    .help-btn {
        background: #FFE66D;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: bold;
        transition: all 0.3s;
    }
    .help-btn:hover {
        transform: scale(1.05);
        background: #FFD700;
    }
    .score-panel {
        background: rgba(255,255,255,0.9);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        position: sticky;
        top: 80px;
    }
    .instruction {
        background: #FFE66D;
        padding: 10px;
        border-radius: 15px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }
    @keyframes popIn {
        from { transform: scale(0); }
        to { transform: scale(1); }
    }
    .completion-modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 30px;
        border-radius: 30px;
        text-align: center;
        z-index: 1000;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        animation: popIn 0.5s ease;
    }
    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        z-index: 999;
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="score-panel">
                <i class="fas fa-puzzle-piece fa-3x text-primary"></i>
                <h3>Puzzle Paru-Paru</h3>
                <div class="instruction">
                    <i class="fas fa-hand-pointer"></i> Klik puzzle untuk menukar posisi!
                </div>
                <div class="mt-3">
                    <p><i class="fas fa-chart-line"></i> Skor: <strong id="score">0</strong></p>
                    <p><i class="fas fa-clock"></i> Waktu: <strong id="timer">00:00</strong></p>
                    <p><i class="fas fa-lightbulb"></i> Bantuan: <strong id="helpsLeft">3</strong></p>
                </div>
                <div class="progress mt-2">
                    <div class="progress-bar bg-success" id="progressBar" style="width: 0%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="puzzle-container">
                <div class="text-center text-white mb-3">
                    <h2>Susun Puzzle Paru-Paru!</h2>
                    <p>Klik puzzle untuk menukar posisi (2x2 lebih mudah!)</p>
                </div>
                
                <div class="help-buttons">
                    <button class="help-btn" onclick="useHint()"><i class="fas fa-eye"></i> Petunjuk</button>
                    <button class="help-btn" onclick="showPreview()"><i class="fas fa-image"></i> Lihat Gambar</button>
                    <button class="help-btn" onclick="shufflePuzzle()"><i class="fas fa-random"></i> Acak Ulang</button>
                </div>
                
                <div class="puzzle-grid" id="puzzleGrid"></div>
                
                <div class="text-center mt-4">
                    <button class="btn btn-warning" onclick="resetGame()">🔄 Game Baru</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const IMAGE_URL = "{{ asset('images/paru.png') }}";
const PUZZLE_SIZE = 2; // 2x2 lebih mudah
let pieces = [];
let moves = 0;
let score = 0;
let gameCompleted = false;
let timerSeconds = 0;
let timerInterval = null;
let helpsLeft = 3;
let hintActive = false;

function initPuzzle() {
    pieces = [];
    for(let i = 0; i < PUZZLE_SIZE * PUZZLE_SIZE - 1; i++) {
        pieces.push(i + 1);
    }
    pieces.push(0);
    
    for(let i = pieces.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [pieces[i], pieces[j]] = [pieces[j], pieces[i]];
    }
    
    moves = 0;
    gameCompleted = false;
    updateUI();
    renderPuzzle();
    startTimer();
}

function renderPuzzle() {
    const grid = document.getElementById('puzzleGrid');
    grid.innerHTML = '';
    
    pieces.forEach((piece, index) => {
        const pieceDiv = document.createElement('div');
        pieceDiv.className = 'puzzle-piece';
        
        if(piece === 0) {
            pieceDiv.classList.add('empty');
            pieceDiv.innerHTML = '<div style="text-align: center; line-height: 100%; font-size: 2rem;">?</div>';
        } else {
            const row = Math.floor((piece - 1) / PUZZLE_SIZE);
            const col = (piece - 1) % PUZZLE_SIZE;
            pieceDiv.style.backgroundImage = `url('${IMAGE_URL}')`;
            pieceDiv.style.backgroundSize = `${PUZZLE_SIZE * 100}% ${PUZZLE_SIZE * 100}%`;
            pieceDiv.style.backgroundPosition = `${-col * 100}% ${-row * 100}%`;
            
            if(hintActive && isPieceCorrect(index, piece)) {
                pieceDiv.style.boxShadow = '0 0 0 3px #4CAF50, 0 0 0 6px #FFE66D';
            }
        }
        
        pieceDiv.addEventListener('click', () => movePiece(index));
        grid.appendChild(pieceDiv);
    });
}

function isPieceCorrect(position, pieceValue) {
    return pieceValue === position + 1;
}

function movePiece(index) {
    if(gameCompleted) return;
    
    const emptyIndex = pieces.indexOf(0);
    const row1 = Math.floor(index / PUZZLE_SIZE);
    const col1 = index % PUZZLE_SIZE;
    const row2 = Math.floor(emptyIndex / PUZZLE_SIZE);
    const col2 = emptyIndex % PUZZLE_SIZE;
    
    if((Math.abs(row1 - row2) + Math.abs(col1 - col2)) === 1) {
        [pieces[index], pieces[emptyIndex]] = [pieces[emptyIndex], pieces[index]];
        moves++;
        updateUI();
        renderPuzzle();
        checkCompletion();
        calculateScore();
    }
}

function calculateScore() {
    let timeBonus = Math.max(0, 120 - timerSeconds);
    let moveBonus = Math.max(0, 30 - moves);
    score = (timeBonus + moveBonus) * 5;
    if(score < 0) score = 0;
    document.getElementById('score').innerText = score;
}

function updateUI() {
    document.getElementById('score').innerText = score;
    document.getElementById('helpsLeft').innerText = helpsLeft;
    const correctCount = pieces.filter((p, i) => p === i + 1).length;
    const percent = (correctCount / 4) * 100;
    document.getElementById('progressBar').style.width = `${percent}%`;
}

function checkCompletion() {
    let correct = true;
    for(let i = 0; i < pieces.length - 1; i++) {
        if(pieces[i] !== i + 1) {
            correct = false;
            break;
        }
    }
    
    if(correct && pieces[pieces.length - 1] === 0) {
        gameCompleted = true;
        stopTimer();
        calculateScore();
        showCompletionModal();
        
        fetch('/puzzle/save-score', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ score: score })
        });
        
        if(window.playSound) window.playSound('complete');
    }
}

function showCompletionModal() {
    const modal = document.createElement('div');
    modal.className = 'completion-modal';
    modal.innerHTML = `
        <div class="display-1">🎉</div>
        <h2>Selamat! Puzzle Selesai!</h2>
        <p>Skor kamu: <strong>${score}</strong> poin</p>
        <p>Langkah: ${moves} | Waktu: ${formatTime(timerSeconds)}</p>
        <button class="btn btn-success mt-3" onclick="location.reload()">Main Lagi</button>
        <button class="btn btn-primary mt-3" onclick="location.href='/games'">Game Lain</button>
    `;
    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    document.body.appendChild(overlay);
    document.body.appendChild(modal);
    
    overlay.onclick = () => {
        modal.remove();
        overlay.remove();
    };
}

function useHint() {
    if(gameCompleted || helpsLeft <= 0) return;
    
    helpsLeft--;
    hintActive = true;
    renderPuzzle();
    
    setTimeout(() => {
        hintActive = false;
        renderPuzzle();
    }, 3000);
    
    updateUI();
}

function showPreview() {
    const modal = document.createElement('div');
    modal.className = 'completion-modal';
    modal.innerHTML = `
        <img src="${IMAGE_URL}" style="width: 200px;">
        <h3>Ini gambar yang harus disusun!</h3>
        <button class="btn btn-primary mt-3" onclick="this.parentElement.remove();document.querySelector('.overlay')?.remove()">Tutup</button>
    `;
    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    document.body.appendChild(overlay);
    document.body.appendChild(modal);
    
    overlay.onclick = () => {
        modal.remove();
        overlay.remove();
    };
}

function shufflePuzzle() {
    if(gameCompleted) return;
    for(let i = pieces.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [pieces[i], pieces[j]] = [pieces[j], pieces[i]];
    }
    renderPuzzle();
}

function resetGame() {
    stopTimer();
    initPuzzle();
}

function startTimer() {
    if(timerInterval) clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        if(!gameCompleted) {
            timerSeconds++;
            document.getElementById('timer').innerText = formatTime(timerSeconds);
            calculateScore();
            document.getElementById('score').innerText = score;
        }
    }, 1000);
}

function stopTimer() {
    if(timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
}

function formatTime(seconds) {
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
}

initPuzzle();
</script>
@endsection