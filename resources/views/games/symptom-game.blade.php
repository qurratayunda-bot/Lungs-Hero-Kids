@extends('layouts.app')

@section('content')
<style>
    .game-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        min-height: 500px;
    }
    
    .symptom-card {
        background: var(--card-bg, #ffffff);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s;
        margin: 10px;
        box-shadow: 0 5px 15px var(--shadow-color, rgba(0,0,0,0.1));
    }
    
    .symptom-card:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 25px var(--hover-shadow, rgba(0,0,0,0.2));
    }
    
    .symptom-image {
        font-size: 4rem;
        margin-bottom: 20px;
    }
    
    .option-btn {
        padding: 12px 25px;
        margin: 10px;
        border-radius: 50px;
        font-size: 1.1rem;
        transition: all 0.3s;
    }
    
    .option-btn:hover:not(:disabled) {
        transform: scale(1.05);
    }
    
    .score-board {
        position: sticky;
        top: 80px;
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px var(--shadow-color, rgba(0,0,0,0.1));
    }
    
    .wrong-count {
        font-size: 1.2rem;
        color: #f44336;
    }
    
    /* Dark mode */
    [data-theme="dark"] .score-board {
        background: #1e1e3a;
        color: #f0f0f0;
    }
    
    [data-theme="dark"] .symptom-card {
        background: #1e1e3a;
        color: #f0f0f0;
    }
    
    [data-theme="dark"] .text-muted {
        color: #aaa !important;
    }
    
    [data-theme="dark"] .text-primary {
        color: #7c9eff !important;
    }
    
    @keyframes shake {
        0%,100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .shake {
        animation: shake 0.3s ease;
    }
    
    @keyframes bounceIn {
        0% { opacity: 0; transform: scale(0.8); }
        100% { opacity: 1; transform: scale(1); }
    }
    
    .bounce-in {
        animation: bounceIn 0.3s ease;
    }
    
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
    
    .fade-out {
        animation: fadeOut 0.5s ease forwards;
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .game-container {
            padding: 20px;
        }
        .symptom-card {
            padding: 20px;
        }
        .symptom-image {
            font-size: 3rem;
        }
        .option-btn {
            padding: 8px 15px;
            font-size: 0.9rem;
        }
        .score-board {
            position: relative;
            top: 0;
            margin-bottom: 20px;
        }
        .wrong-count {
            font-size: 1rem;
        }
        .game-header-image {
            width: 60px;
            height: 60px;
        }
    }
    
    @media (max-width: 480px) {
        .game-container {
            padding: 15px;
        }
        .symptom-card {
            padding: 15px;
        }
        .symptom-image {
            font-size: 2.5rem;
        }
        .option-btn {
            padding: 6px 10px;
            font-size: 0.8rem;
        }
        .score-board h2 {
            font-size: 1.5rem;
        }
        .game-header-image {
            width: 50px;
            height: 50px;
        }
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <div class="score-board">
                <i class="fas fa-star fa-2x text-warning"></i>
                <h2 class="text-primary" id="scoreDisplay">0</h2>
                <p>Skor Kamu</p>
                <div class="progress mt-2" style="height: 10px;">
                    <div class="progress-bar bg-success" id="progressBar" style="width: 0%"></div>
                </div>
                <p class="mt-2">Soal ke: <span id="questionCount">0</span> dari <span id="totalQuestions"></span></p>
                <div class="wrong-count mt-3">
                    <i class="fas fa-exclamation-triangle"></i> Salah: <span id="wrongCount">0</span>/3
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="game-container">
                <div class="text-center text-white mb-4">
                    <img src="{{ asset('images/tebak.png') }}" class="game-header-image" alt="Tebak Gejala"
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                    <h2 class="mt-2">Tebak Gejala!</h2>
                </div>
                <div id="gameArea" class="text-center"></div>
            </div>
        </div>
    </div>
</div>

<script>
const symptoms = @json($symptoms);
let currentIndex = 0;
let score = 0;
let wrongAnswers = 0;
const maxWrong = 3;
let totalQuestions = symptoms.length;
let feedbackShown = false;

document.getElementById('totalQuestions').innerText = totalQuestions;

// ============================================
// MAPPING GEJALA KE 1 EMOJI SAJA
// ============================================
function getSymptomEmoji(symptomName) {
    const emojiMap = {
        'Batuk': '😷',
        'Sesak': '💨',
        'Demam': '🤒',
        'Pilek': '👃',
        'Sakit perut': '😖',
        'Sakit kepala': '🤕',
        'Mata gatal': '👀',
        'Telinga sakit': '👂',
        'default': '🫁'
    };
    
    for(let [key, emoji] of Object.entries(emojiMap)) {
        if(symptomName.toLowerCase().includes(key.toLowerCase())) {
            return emoji;
        }
    }
    return emojiMap.default;
}

function loadQuestion() {
    if(currentIndex >= totalQuestions) {
        showResult();
        return;
    }
    
    if(wrongAnswers >= maxWrong) {
        showGameOver();
        return;
    }
    
    const symptom = symptoms[currentIndex];
    const emoji = getSymptomEmoji(symptom.symptom_name);
    
    const html = `
        <div class="symptom-card bounce-in">
            <div class="symptom-image">${emoji}</div>
            <h3 class="my-3">${symptom.symptom_name}</h3>
            <p class="text-muted">${symptom.description || 'Apa gejala ini termasuk penyakit paru-paru?'}</p>
            <div class="row mt-4">
                <div class="col-6">
                    <button class="btn btn-success btn-lg w-100 option-btn" onclick="answer(true)">
                        ✅ Ya, ini gejala
                    </button>
                </div>
                <div class="col-6">
                    <button class="btn btn-danger btn-lg w-100 option-btn" onclick="answer(false)">
                        ❌ Bukan gejala
                    </button>
                </div>
            </div>
        </div>
    `;
    document.getElementById('gameArea').innerHTML = html;
    document.getElementById('questionCount').innerText = currentIndex + 1;
    updateProgress();
    feedbackShown = false;
}

async function answer(isYes) {
    if(feedbackShown) return;
    feedbackShown = true;
    
    const symptom = symptoms[currentIndex];
    const userAnswer = isYes ? 1 : 0;
    const isCorrect = (symptom.is_correct == userAnswer);
    
    // Tampilkan feedback
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert alert-${isCorrect ? 'success' : 'danger'} mt-3 bounce-in`;
    
    if(isCorrect) {
        messageDiv.innerHTML = `✅ <strong>Benar!</strong> ${symptom.fun_fact || 'Selamat! Jawabanmu tepat.'}`;
        score += symptom.points;
        document.getElementById('scoreDisplay').innerText = score;
        
        await fetch('/games/check-symptom', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ symptom_id: symptom.id, user_answer: userAnswer })
        });
        
        if(window.playSound) window.playSound('correct');
    } else {
        wrongAnswers++;
        document.getElementById('wrongCount').innerText = wrongAnswers;
        messageDiv.innerHTML = `❌ <strong>Salah!</strong> ${symptom.fun_fact || 'Yuk, pelajari lagi materi tentang gejala penyakit paru-paru!'}`;
        
        if(window.playSound) window.playSound('wrong');
        
        // Animasi shake
        const symptomCard = document.querySelector('.symptom-card');
        if(symptomCard) {
            symptomCard.classList.add('shake');
            setTimeout(() => {
                symptomCard.classList.remove('shake');
            }, 300);
        }
        
        if(wrongAnswers >= maxWrong) {
            messageDiv.innerHTML += `<br><br><strong>⚠️ Kamu sudah salah 3 kali! Game akan dimulai dari awal.</strong>`;
        }
    }
    
    document.getElementById('gameArea').appendChild(messageDiv);
    
    // Disable buttons
    document.querySelectorAll('#gameArea .option-btn').forEach(btn => {
        btn.disabled = true;
        btn.style.opacity = '0.6';
    });
    
    // DELAY 1000ms
    setTimeout(() => {
        if(wrongAnswers >= maxWrong) {
            resetGame();
        } else {
            currentIndex++;
            loadQuestion();
        }
    }, 1000);
}

function updateProgress() {
    const percent = ((currentIndex + 1) / totalQuestions) * 100;
    document.getElementById('progressBar').style.width = `${percent}%`;
    document.getElementById('progressBar').setAttribute('aria-valuenow', percent);
}

function resetGame() {
    currentIndex = 0;
    score = 0;
    wrongAnswers = 0;
    document.getElementById('scoreDisplay').innerText = score;
    document.getElementById('wrongCount').innerText = wrongAnswers;
    
    // Animasi fade out lalu load ulang
    const gameArea = document.getElementById('gameArea');
    gameArea.classList.add('fade-out');
    setTimeout(() => {
        loadQuestion();
        gameArea.classList.remove('fade-out');
    }, 300);
}

function showGameOver() {
    const resultHtml = `
        <div class="symptom-card text-center">
            <div class="display-1">💀</div>
            <h2>Game Over!</h2>
            <h3 class="text-danger">Kamu salah 3 kali!</h3>
            <p class="mt-3">Skor akhir: <strong style="font-size: 1.5rem;">${score}</strong> poin</p>
            <div class="row mt-4">
                <div class="col-6">
                    <button class="btn btn-warning btn-lg w-100" onclick="resetGame()">
                        🔄 Mulai Lagi
                    </button>
                </div>
                <div class="col-6">
                    <a href="/games" class="btn btn-primary btn-lg w-100">
                        🎮 Pilih Game Lain
                    </a>
                </div>
            </div>
        </div>
    `;
    document.getElementById('gameArea').innerHTML = resultHtml;
    
    if(window.playSound) window.playSound('wrong');
}

function showResult() {
    const resultHtml = `
        <div class="symptom-card text-center">
            <div class="display-1">🏆</div>
            <h2>🎉 Game Selesai! 🎉</h2>
            <h3 class="text-primary" style="font-size: 2rem;">${score} poin</h3>
            <p>${score >= 50 ? '🌟 Kamu layak jadi Pahlawan Paru-Paru! 🌟' : '💪 Ayo coba lagi, kamu pasti bisa! 💪'}</p>
            <div class="progress mt-3" style="height: 10px; max-width: 200px; margin: 0 auto;">
                <div class="progress-bar bg-success" style="width: ${Math.min(100, (score/100)*100)}%"></div>
            </div>
            <div class="row mt-4">
                <div class="col-6">
                    <a href="/games" class="btn btn-warning btn-lg w-100">
                        🎮 Main Game Lain
                    </a>
                </div>
                <div class="col-6">
                    <a href="/quiz" class="btn btn-success btn-lg w-100">
                        📝 Ikuti Quiz
                    </a>
                </div>
            </div>
        </div>
    `;
    document.getElementById('gameArea').innerHTML = resultHtml;
    
    // Play suara selesai
    if(window.playSound) window.playSound('complete');
}

// Start game
loadQuestion();
</script>
@endsection