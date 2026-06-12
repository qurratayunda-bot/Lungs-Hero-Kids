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
        background: #FF9800;
        color: white;
        border: none;
        padding: 5px 15px;
        border-radius: 20px;
        margin-top: 10px;
        margin-right: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .clue-btn:hover {
        transform: scale(1.05);
        background: #f57c00;
    }
    
    .clue-text {
        background: #FFF3E0;
        padding: 8px 12px;
        border-radius: 10px;
        margin-top: 10px;
        display: inline-block;
        font-size: 0.9rem;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .progress-info {
        text-align: center;
        margin-bottom: 20px;
        font-size: 1.1rem;
    }
    
    .progress-info .badge {
        padding: 10px 20px;
        font-size: 1rem;
        border-radius: 30px;
    }
    
    .wrong-limit {
        text-align: center;
        margin-bottom: 20px;
        padding: 12px;
        background: #ffebee;
        border-radius: 30px;
        color: #c62828;
        font-weight: bold;
        animation: shake 0.5s ease;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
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
            padding: 4px 12px;
            font-size: 0.75rem;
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
        <span class="badge bg-danger ms-2">
            <i class="fas fa-exclamation-triangle"></i> Kesempatan Salah: <span id="wrongCount">0</span>/3
        </span>
    </div>
    
    <div id="wrongLimitMessage" class="wrong-limit" style="display: none;">
        <i class="fas fa-exclamation-circle"></i> Kamu sudah salah 3 kali! Quiz akan dimulai dari awal.
    </div>
    
    <div id="questionsContainer"></div>
    
    <div class="text-center mt-4">
        <button class="btn btn-success btn-lg" id="submitBtn" onclick="submitAll()">
            <i class="fas fa-check-circle"></i> Selesai & Lihat Hasil
        </button>
    </div>
</div>

<!-- Modal Hasil -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-trophy"></i> Hasil Quiz</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="resultBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memproses hasil...</p>
                </div>
            </div>
            <div class="modal-footer">
                <a href="/badge" class="btn btn-warning">
                    <i class="fas fa-medal"></i> Lihat Reward
                </a>
                <a href="/games" class="btn btn-primary">
                    <i class="fas fa-gamepad"></i> Main Game
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Data quiz dari server (diharapkan 7 soal)
const quizzes = @json($quizzes);
let userAnswers = {};
let clueUsed = {};
let wrongAnswers = 0;
const maxWrong = 3;
let resetTimeout = null;

// Total soal
const totalQuestions = quizzes.length;
document.getElementById('totalQuestions').innerText = totalQuestions;

// ============================================
// 3 CLUE UNTUK SETIAP SOAL (7 SOAL)
// ============================================
const clues = [
    ['Fungsi utama paru-paru', 'Kita melakukannya setiap saat', 'Mengambil oksigen dari udara'],
    ['Kaya vitamin C', 'Apel dan jeruk', 'Baik untuk sistem imun tubuh'],
    ['Berbahaya untuk kesehatan', 'Menyebabkan batuk dan sesak', 'Jauhi dari anak-anak'],
    ['Gejala pneumonia pada anak', 'Disertai demam tinggi', 'Napas menjadi cepat dan pendek'],
    ['Meningkatkan kapasitas paru', 'Lari, renang, bersepeda', 'Baik untuk kesehatan tubuh'],
    ['Bisa menyebabkan infeksi', 'Menyerang sistem pernapasan', 'Perlu dilawan dengan imun tubuh'],
    ['Mentor di website ini', 'Karakter dokter spesialis', 'Membimbing kesehatan paru-paru anak']
];

// Fungsi untuk update pesan batas salah
function updateWrongLimitMessage() {
    const messageDiv = document.getElementById('wrongLimitMessage');
    const wrongCountSpan = document.getElementById('wrongCount');
    wrongCountSpan.innerText = wrongAnswers;
    
    if(wrongAnswers >= maxWrong) {
        messageDiv.style.display = 'block';
        
        // Mainkan suara error
        if(window.playSound) window.playSound('wrong');
        
        // Reset quiz setelah 2 detik
        if(resetTimeout) clearTimeout(resetTimeout);
        resetTimeout = setTimeout(() => {
            resetQuiz();
            messageDiv.style.display = 'none';
        }, 2000);
    }
}

// Fungsi reset quiz
function resetQuiz() {
    userAnswers = {};
    clueUsed = {};
    wrongAnswers = 0;
    updateWrongLimitMessage();
    renderQuestions();
    updateAnsweredCount();
    
    // Enable submit button
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = false;
    submitBtn.style.opacity = '1';
    
    // Tampilkan notifikasi
    alert('Quiz dimulai ulang! Coba lebih teliti ya!');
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
        const safeOptionA = quiz.option_a.replace(/'/g, "\\'");
        const safeOptionB = quiz.option_b.replace(/'/g, "\\'");
        const safeOptionC = quiz.option_c.replace(/'/g, "\\'");
        const safeOptionD = quiz.option_d.replace(/'/g, "\\'");
        
        div.innerHTML = `
            <h4><span class="badge bg-primary rounded-pill me-2">${idx + 1}</span> ${quiz.question}</h4>
            <div class="row mt-3" id="options-${idx}">
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionA}')">A. ${quiz.option_a}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionB}')">B. ${quiz.option_b}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionC}')">C. ${quiz.option_c}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${safeOptionD}')">D. ${quiz.option_d}</button></div>
            </div>
            <div class="mt-2">
                <button class="clue-btn" onclick="showClue(${idx})">
                    <i class="fas fa-lightbulb"></i> Minta Clue (${3 - (clueUsed[idx] || 0)}/3)
                </button>
                <div id="clue-area-${idx}" class="mt-2"></div>
            </div>
            <div id="answer-status-${idx}" class="answer-status" style="display: none;"></div>
        `;
        container.appendChild(div);
        
        // Jika sudah dijawab sebelumnya (setelah reset, ini tidak akan terjadi)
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

// Fungsi menampilkan clue
function showClue(idx) {
    if(userAnswers[idx]) {
        alert('Soal sudah dijawab! Tidak bisa minta clue lagi.');
        return;
    }
    
    if(!clueUsed[idx]) clueUsed[idx] = 0;
    
    if(clueUsed[idx] >= 3) {
        alert('Clue sudah habis! Coba jawab sendiri ya!');
        return;
    }
    
    const clueText = clues[idx][clueUsed[idx]];
    const clueArea = document.getElementById(`clue-area-${idx}`);
    clueArea.innerHTML += `<div class="clue-text"><i class="fas fa-lightbulb"></i> ${clueText}</div>`;
    clueUsed[idx]++;
    
    // Update button text
    const clueBtn = document.querySelector(`#question-${idx} .clue-btn`);
    if(clueBtn) {
        clueBtn.innerHTML = `<i class="fas fa-lightbulb"></i> Minta Clue (${3 - clueUsed[idx]}/3)`;
    }
    
    if(window.playSound) window.playSound('click');
}

// Fungsi menjawab soal
function selectAnswer(idx, answer) {
    // Cek apakah sudah dijawab
    if(userAnswers[idx]) return;
    
    // Cek apakah sudah mencapai batas salah
    if(wrongAnswers >= maxWrong) {
        alert('Kamu sudah salah 3 kali! Quiz akan direset.');
        return;
    }
    
    const isCorrect = (answer === quizzes[idx].correct_answer);
    
    // Jika salah, tambah counter wrong
    if(!isCorrect) {
        wrongAnswers++;
        updateWrongLimitMessage();
    }
    
    // Simpan jawaban
    userAnswers[idx] = { answer, isCorrect };
    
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
    
    // Cek apakah semua soal sudah terjawab
    checkAllAnswered();
}

// Update jumlah soal yang sudah dijawab
function updateAnsweredCount() {
    const count = Object.keys(userAnswers).length;
    document.getElementById('answeredCount').innerText = count;
}

// Cek apakah semua soal sudah dijawab
function checkAllAnswered() {
    if(Object.keys(userAnswers).length === totalQuestions) {
        // Semua sudah terjawab, enable tombol submit
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
    }
}

// Submit semua jawaban
function submitAll() {
    // Cek jika masih ada yang belum dijawab
    if(Object.keys(userAnswers).length < totalQuestions) {
        alert(`Kamu baru menjawab ${Object.keys(userAnswers).length} dari ${totalQuestions} soal. Selesaikan dulu ya!`);
        return;
    }
    
    // Cek jika sudah salah 3 kali
    if(wrongAnswers >= maxWrong) {
        alert('Kamu sudah salah 3 kali! Quiz akan dimulai ulang.');
        resetQuiz();
        return;
    }
    
    let correctCount = 0;
    for(let i = 0; i < totalQuestions; i++) {
        if(userAnswers[i] && userAnswers[i].isCorrect) correctCount++;
    }
    
    const finalScore = correctCount * 10;
    const maxScore = totalQuestions * 10;
    const percentage = Math.round((finalScore / maxScore) * 100);
    
    // Tampilkan modal hasil
    const resultBody = document.getElementById('resultBody');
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
    
    resultBody.innerHTML = `
        <div class="text-center">
            <div class="display-1">${medalIcon}</div>
            <h3>Skor Akhir: ${finalScore} / ${maxScore}</h3>
            <div class="progress mt-3 mb-4" style="height: 25px;">
                <div class="progress-bar bg-success" style="width: ${percentage}%">
                    ${percentage}%
                </div>
            </div>
            <div class="alert ${percentage >= 70 ? 'alert-success' : (percentage >= 50 ? 'alert-info' : 'alert-warning')}">
                <strong>${correctCount} dari ${totalQuestions} jawaban benar!</strong>
                <br>
                ${message}
            </div>
            <div class="mt-3">
                <p><i class="fas fa-star text-warning"></i> Poin yang didapat: +${finalScore}</p>
            </div>
        </div>
    `;
    
    // Tampilkan modal
    const resultModal = new bootstrap.Modal(document.getElementById('resultModal'));
    resultModal.show();
    
    // Simpan skor ke server
    fetch('/quiz/save-score', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ score: finalScore })
    }).catch(e => console.log('Save error:', e));
    
    if(window.playSound) window.playSound('complete');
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