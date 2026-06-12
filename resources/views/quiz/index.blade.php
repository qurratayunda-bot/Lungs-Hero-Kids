@extends('layouts.app')

@section('content')
<style>
    .quiz-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    
    .quiz-header img {
        width: 60px;
        margin-bottom: 15px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .quiz-header h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .quiz-header p {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .question-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    
    .question-card:hover {
        transform: translateY(-3px);
    }
    
    .option-btn {
        background: #f0f0f0;
        border: none;
        padding: 12px 20px;
        border-radius: 15px;
        margin: 5px;
        width: calc(50% - 10px);
        transition: all 0.3s;
        cursor: pointer;
        font-weight: 500;
    }
    
    .option-btn:hover:not(:disabled) {
        background: #667eea;
        color: white;
        transform: scale(1.02);
    }
    
    .option-btn.correct {
        background: #4CAF50;
        color: white;
    }
    
    .option-btn.wrong {
        background: #f44336;
        color: white;
    }
    
    .option-btn:disabled {
        cursor: not-allowed;
        opacity: 0.7;
    }
    
    .clue-btn {
        background: linear-gradient(135deg, #FF9800, #f57c00);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: bold;
    }
    
    .clue-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    
    .clue-text {
        background: #FFF3E0;
        padding: 10px 15px;
        border-radius: 15px;
        margin-top: 10px;
        display: inline-block;
        font-size: 0.9rem;
        animation: fadeIn 0.3s ease;
        border-left: 4px solid #FF9800;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .progress-info {
        text-align: center;
        margin-bottom: 20px;
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .progress-info .badge {
        padding: 10px 20px;
        font-size: 1rem;
        border-radius: 30px;
    }
    
    .answer-status {
        margin-top: 15px;
        padding: 8px;
        border-radius: 10px;
        text-align: center;
    }
    
    .answer-status.correct {
        background: #d4edda;
        color: #155724;
    }
    
    .answer-status.wrong {
        background: #f8d7da;
        color: #721c24;
    }
    
    /* Modal Styles */
    .result-modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: 30px;
        padding: 30px;
        z-index: 1000;
        width: 90%;
        max-width: 600px;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .quiz-header {
            padding: 20px;
        }
        .quiz-header h1 {
            font-size: 1.5rem;
        }
        .quiz-header p {
            font-size: 0.85rem;
        }
        .quiz-header img {
            width: 45px;
        }
        .question-card {
            padding: 15px;
        }
        .option-btn {
            padding: 8px 12px;
            font-size: 0.8rem;
        }
        .clue-btn {
            padding: 6px 15px;
            font-size: 0.8rem;
        }
        .clue-text {
            font-size: 0.75rem;
        }
        .progress-info .badge {
            padding: 6px 12px;
            font-size: 0.8rem;
        }
    }
    
    @media (max-width: 576px) {
        .option-btn {
            width: 100%;
        }
        .question-card h4 {
            font-size: 0.95rem;
        }
        .progress-info {
            gap: 8px;
        }
    }
</style>

<div class="quiz-header">
    <img src="{{ asset('images/quiz.png') }}" alt="Quiz" 
         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
    <h1 class="display-5">Quiz Pahlawan Paru-Paru</h1>
    <p>Uji pengetahuanmu tentang kesehatan paru-paru bersama Dr. Faeza Pulmo</p>
</div>

<div class="container">
    <div class="progress-info">
        <span class="badge bg-primary">
            <i class="fas fa-check-circle"></i> Terjawab: <span id="answeredCount">0</span>/<span id="totalQuestions">7</span>
        </span>
        <button class="clue-btn" onclick="showGlobalClue()">
            <i class="fas fa-lightbulb"></i> Minta Clue (<span id="remainingClues">3</span>/3)
        </button>
    </div>
    
    <div id="globalClueArea" class="text-center mt-2 mb-3" style="min-height: 50px;"></div>
    
    <div id="questionsContainer"></div>
    
    <div class="text-center mt-4">
        <button class="btn btn-success btn-lg" id="submitBtn" onclick="submitQuiz()">
            <i class="fas fa-check-circle"></i> Selesai & Lihat Hasil
        </button>
    </div>
</div>

<script>
// Data quiz dari server
const quizzes = @json($quizzes);
let userAnswers = {};

// Global clue - 3 CLUE
let globalClueIndex = 0;
const maxClues = 3;
const allClues = [
    "💡 Petunjuk: Fungsi utama paru-paru adalah untuk bernapas!",
    "💡 Petunjuk: Buah-buahan seperti apel dan jeruk baik untuk paru-paru!",
    "💡 Petunjuk: Asap rokok sangat berbahaya untuk kesehatan paru-paru!"
];

// Penjelasan untuk setiap soal
const explanations = {
    0: "Paru-paru adalah organ utama pernapasan yang bertugas mengambil oksigen dan membuang karbon dioksida.",
    1: "Buah-buahan kaya antioksidan yang melindungi jaringan paru-paru dari kerusakan.",
    2: "Asap rokok mengandung lebih dari 7000 bahan kimia berbahaya yang merusak paru-paru.",
    3: "Bronkopneumonia adalah infeksi paru-paru yang menyebabkan peradangan pada kantung udara.",
    4: "Olahraga teratur meningkatkan kapasitas paru-paru hingga 15%!",
    5: "Virus dan bakteri dapat menyebabkan infeksi saluran pernapasan seperti pneumonia.",
    6: "Dr. Faeza Pulmo adalah mentor kesehatan paru-paru di Lung Hero Kids!"
};

// Total soal
const totalQuestions = quizzes.length;
document.getElementById('totalQuestions').innerText = totalQuestions;
document.getElementById('remainingClues').innerText = maxClues;

// Fungsi menampilkan global clue
function showGlobalClue() {
    if(globalClueIndex < maxClues) {
        const clueArea = document.getElementById('globalClueArea');
        const clueDiv = document.createElement('div');
        clueDiv.className = 'clue-text';
        clueDiv.innerHTML = `<i class="fas fa-lightbulb"></i> ${allClues[globalClueIndex]}`;
        clueArea.appendChild(clueDiv);
        globalClueIndex++;
        
        // Update sisa clue
        const remaining = maxClues - globalClueIndex;
        document.getElementById('remainingClues').innerText = remaining;
        
        if(window.playSound) window.playSound('click');
        
        // Auto scroll ke clue terbaru
        clueDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        alert('Clue sudah habis! Coba jawab sendiri ya!');
    }
}

// Fungsi render semua soal
function renderQuestions() {
    const container = document.getElementById('questionsContainer');
    container.innerHTML = '';
    
    quizzes.forEach((quiz, idx) => {
        const isAnswered = userAnswers[idx] !== undefined;
        const div = document.createElement('div');
        div.className = 'question-card';
        div.id = `question-${idx}`;
        
        // Escape string untuk menghindari error
        const safeOptionA = (quiz.option_a || '').replace(/'/g, "\\'");
        const safeOptionB = (quiz.option_b || '').replace(/'/g, "\\'");
        const safeOptionC = (quiz.option_c || '').replace(/'/g, "\\'");
        const safeOptionD = (quiz.option_d || '').replace(/'/g, "\\'");
        
        div.innerHTML = `
            <h4><span class="badge bg-primary rounded-pill me-2">${idx + 1}</span> ${quiz.question}</h4>
            <div class="row mt-3" id="options-${idx}">
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionA}')">A. ${quiz.option_a}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionB}')">B. ${quiz.option_b}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionC}')">C. ${quiz.option_c}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionD}')">D. ${quiz.option_d}</button></div>
            </div>
            <div id="answer-status-${idx}" class="answer-status" style="display: none;"></div>
        `;
        container.appendChild(div);
        
        // Jika sudah dijawab sebelumnya
        if(isAnswered) {
            const isCorrect = userAnswers[idx].isCorrect;
            const statusDiv = document.getElementById(`answer-status-${idx}`);
            statusDiv.style.display = 'block';
            statusDiv.className = `answer-status ${isCorrect ? 'correct' : 'wrong'}`;
            statusDiv.innerHTML = isCorrect ? 
                '<i class="fas fa-check-circle"></i> Jawaban Benar! +10 poin' : 
                `<i class="fas fa-times-circle"></i> Jawaban Salah! Jawaban benar: ${quiz.correct_answer}`;
            
            // Disable buttons
            const optionsDiv = document.getElementById(`options-${idx}`);
            if(optionsDiv) {
                const buttons = optionsDiv.querySelectorAll('.option-btn');
                buttons.forEach(btn => {
                    btn.disabled = true;
                    if(btn.innerText.includes(quiz.correct_answer)) {
                        btn.classList.add('correct');
                    }
                    if(btn.innerText.includes(userAnswers[idx].answer) && userAnswers[idx].answer !== quiz.correct_answer) {
                        btn.classList.add('wrong');
                    }
                });
            }
        }
    });
}

// Fungsi menjawab soal
function selectAnswer(idx, answer) {
    // Cek apakah sudah dijawab
    if(userAnswers[idx]) return;
    
    const isCorrect = (answer === quizzes[idx].correct_answer);
    
    // Simpan jawaban
    userAnswers[idx] = { answer, isCorrect, correctAnswer: quizzes[idx].correct_answer };
    
    // Tampilkan status
    const statusDiv = document.getElementById(`answer-status-${idx}`);
    statusDiv.style.display = 'block';
    if(isCorrect) {
        statusDiv.className = 'answer-status correct';
        statusDiv.innerHTML = '<i class="fas fa-check-circle"></i> Jawaban Benar! +10 poin';
    } else {
        statusDiv.className = 'answer-status wrong';
        statusDiv.innerHTML = `<i class="fas fa-times-circle"></i> Jawaban Salah! Jawaban benar: ${quizzes[idx].correct_answer}`;
    }
    
    // Highlight tombol yang benar dan salah
    const optionsDiv = document.getElementById(`options-${idx}`);
    const buttons = optionsDiv.querySelectorAll('.option-btn');
    buttons.forEach(btn => {
        btn.disabled = true;
        if(btn.innerText.includes(quizzes[idx].correct_answer)) {
            btn.classList.add('correct');
        }
        if(btn.innerText.includes(answer) && answer !== quizzes[idx].correct_answer) {
            btn.classList.add('wrong');
        }
    });
    
    // Update counter
    updateAnsweredCount();
    
    // Mainkan suara
    if(window.playSound) {
        window.playSound(isCorrect ? 'correct' : 'wrong');
    }
}

// Update jumlah soal yang sudah dijawab
function updateAnsweredCount() {
    const count = Object.keys(userAnswers).length;
    document.getElementById('answeredCount').innerText = count;
}

// Submit semua jawaban
function submitQuiz() {
    let correctCount = 0;
    let resultHtml = '<h3 class="text-center mb-4">📊 Hasil Quiz 📊</h3>';
    
    for(let i = 0; i < quizzes.length; i++) {
        if(userAnswers[i] && userAnswers[i].isCorrect) {
            correctCount++;
            resultHtml += `<div class="alert alert-success mt-2">
                <strong>✅ Soal ${i+1}: Benar!</strong><br>
                📝 Penjelasan: ${explanations[i] || 'Selamat! Jawabanmu tepat.'}
            </div>`;
        } else if(userAnswers[i]) {
            resultHtml += `<div class="alert alert-danger mt-2">
                <strong>❌ Soal ${i+1}: Salah</strong><br>
                📝 Jawaban benar: <strong>${userAnswers[i].correctAnswer}</strong><br>
                📖 Penjelasan: ${explanations[i] || 'Yuk pelajari lagi materi tentang ini!'}
            </div>`;
        } else {
            resultHtml += `<div class="alert alert-warning mt-2">
                <strong>⚠️ Soal ${i+1}: Belum dijawab</strong><br>
                📖 Jawaban benar: <strong>${quizzes[i].correct_answer}</strong>
            </div>`;
        }
    }
    
    const finalScore = correctCount * 10;
    const maxScore = quizzes.length * 10;
    const percentage = Math.round((finalScore / maxScore) * 100);
    
    let medalIcon = '';
    let message = '';
    
    if(percentage >= 80) {
        medalIcon = '🏆';
        message = '🎉 Luar biasa! Kamu benar-benar Pahlawan Paru-Paru! 🎉';
    } else if(percentage >= 60) {
        medalIcon = '👍';
        message = '👍 Bagus! Terus belajar dan tingkatkan lagi! 👍';
    } else {
        medalIcon = '💪';
        message = '💪 Jangan menyerah! Baca materi dan coba lagi! 💪';
    }
    
    resultHtml = `
        <div class="text-center">
            <div class="display-1">${medalIcon}</div>
            <h2>🏆 Skor Akhir: ${finalScore} / ${maxScore} 🏆</h2>
            <div class="progress mt-3 mb-4" style="height: 25px;">
                <div class="progress-bar bg-success" style="width: ${percentage}%">
                    ${percentage}%
                </div>
            </div>
            <p><strong>Jawaban benar: ${correctCount} dari ${quizzes.length} soal</strong></p>
            <div class="alert ${percentage >= 70 ? 'alert-success' : (percentage >= 50 ? 'alert-info' : 'alert-warning')}">
                ${message}
            </div>
            <div class="mt-3">
                <p><i class="fas fa-star text-warning"></i> Poin yang didapat: +${finalScore}</p>
            </div>
            ${resultHtml}
            <div class="text-center mt-4">
                <button class="btn btn-primary" onclick="closeModal()">Tutup</button>
                <button class="btn btn-success" onclick="location.reload()">Ulang Quiz</button>
                <a href="/games" class="btn btn-warning">Main Game</a>
            </div>
        </div>
    `;
    
    // Show modal
    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    const modal = document.createElement('div');
    modal.className = 'result-modal';
    modal.innerHTML = resultHtml;
    document.body.appendChild(overlay);
    document.body.appendChild(modal);
    
    overlay.onclick = () => {
        modal.remove();
        overlay.remove();
    };
    
    // Play complete sound
    if(window.playSound) window.playSound('complete');
    
    // Save score to server
    fetch('/quiz/save-score', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ score: finalScore })
    }).catch(e => console.log('Save error:', e));
}

function closeModal() {
    document.querySelector('.overlay')?.remove();
    document.querySelector('.result-modal')?.remove();
}

// Render soal saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    renderQuestions();
    
    // Animasi fade in untuk card
    const cards = document.querySelectorAll('.question-card');
    cards.forEach((card, idx) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, idx * 100);
    });
});
</script>
@endsection