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
    .question-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .option-btn {
        background: #f0f0f0;
        border: none;
        padding: 12px 20px;
        border-radius: 15px;
        margin: 5px;
        width: calc(50% - 10px);
        transition: all 0.3s;
    }
    .option-btn:hover:not(:disabled) {
        background: #667eea;
        color: white;
    }
    .clue-btn {
        background: #FF9800;
        color: white;
        border: none;
        padding: 5px 15px;
        border-radius: 20px;
        margin-top: 10px;
        margin-right: 10px;
    }
    .progress-info {
        text-align: center;
        margin-bottom: 20px;
        font-size: 1.1rem;
    }
</style>

<div class="quiz-header">
    <img src="{{ asset('images/quiz.png') }}" style="width: 60px;">
    <h1 class="display-5">Quiz Pahlawan Paru-Paru!</h1>
    <p>Uji pengetahuanmu tentang kesehatan paru-paru</p>
</div>

<div class="container">
    <div class="progress-info">
        <span class="badge bg-primary">Terjawab: <span id="answeredCount">0</span>/{{ count($quizzes) }}</span>
        <button class="clue-btn ms-2" onclick="showGlobalClue()">🔍 Minta Clue (<span id="remainingClues">3</span>/3)</button>
    </div>
    
    <div id="globalClueArea" class="text-center mt-2 mb-3"></div>
    <div id="questionsContainer"></div>
    
    <div class="text-center mt-4">
        <button class="btn btn-success btn-lg" id="submitBtn" onclick="submitQuiz()">Selesai & Lihat Hasil</button>
    </div>
</div>

<script>
const quizzes = @json($quizzes);
let userAnswers = {};
let globalClueIndex = 0;
const maxClues = 3;

const allClues = [
    "💡 Petunjuk: Fungsi utama paru-paru adalah untuk bernapas!",
    "💡 Petunjuk: Buah-buahan seperti apel dan jeruk baik untuk paru-paru!",
    "💡 Petunjuk: Asap rokok sangat berbahaya untuk kesehatan paru-paru!"
];

const explanations = {
    0: "Paru-paru adalah organ utama pernapasan yang bertugas mengambil oksigen dan membuang karbon dioksida.",
    1: "Buah-buahan kaya antioksidan yang melindungi jaringan paru-paru dari kerusakan.",
    2: "Asap rokok mengandung lebih dari 7000 bahan kimia berbahaya yang merusak paru-paru.",
    3: "Bronkopneumonia adalah infeksi paru-paru yang menyebabkan peradangan pada kantung udara.",
    4: "Olahraga teratur meningkatkan kapasitas paru-paru hingga 15%!",
    5: "Virus dan bakteri dapat menyebabkan infeksi saluran pernapasan seperti pneumonia.",
    6: "Dr. Faeza Pulmo adalah mentor kesehatan paru-paru di Lung Hero Kids!"
};

function showGlobalClue() {
    if(globalClueIndex < maxClues) {
        const clueArea = document.getElementById('globalClueArea');
        clueArea.innerHTML += `<div class="alert alert-info">${allClues[globalClueIndex]}</div>`;
        globalClueIndex++;
        document.getElementById('remainingClues').innerText = maxClues - globalClueIndex;
    } else {
        alert('Clue sudah habis! Coba jawab sendiri ya!');
    }
}

function renderQuestions() {
    const container = document.getElementById('questionsContainer');
    container.innerHTML = '';
    
    quizzes.forEach((quiz, idx) => {
        const div = document.createElement('div');
        div.className = 'question-card';
        div.id = `question-${idx}`;
        div.innerHTML = `
            <h4>Soal ${idx + 1}: ${quiz.question}</h4>
            <div class="row mt-3">
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${quiz.option_a}')">A. ${quiz.option_a}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${quiz.option_b}')">B. ${quiz.option_b}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${quiz.option_c}')">C. ${quiz.option_c}</button></div>
                <div class="col-6"><button class="option-btn" onclick="selectAnswer(${idx}, '${quiz.option_d}')">D. ${quiz.option_d}</button></div>
            </div>
            <div id="answer-status-${idx}" class="mt-2"></div>
        `;
        container.appendChild(div);
    });
}

function selectAnswer(idx, answer) {
    if(userAnswers[idx]) return;
    
    const isCorrect = (answer === quizzes[idx].correct_answer);
    userAnswers[idx] = { answer, isCorrect, correctAnswer: quizzes[idx].correct_answer };
    
    const statusDiv = document.getElementById(`answer-status-${idx}`);
    if(isCorrect) {
        statusDiv.innerHTML = '<span class="badge bg-success">✓ Jawaban Benar!</span>';
    } else {
        statusDiv.innerHTML = `<span class="badge bg-danger">✗ Jawaban Salah! Jawaban benar: ${quizzes[idx].correct_answer}</span>`;
    }
    
    document.querySelectorAll(`#question-${idx} .option-btn`).forEach(btn => btn.disabled = true);
    updateAnsweredCount();
}

function updateAnsweredCount() {
    const count = Object.keys(userAnswers).length;
    document.getElementById('answeredCount').innerText = count;
}

function submitQuiz() {
    let correctCount = 0;
    let resultHtml = '<h3>📊 Hasil Quiz 📊</h3>';
    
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
                📝 Jawaban benar: ${userAnswers[i].correctAnswer}<br>
                📖 Penjelasan: ${explanations[i] || 'Yuk pelajari lagi materi tentang ini!'}
            </div>`;
        } else {
            resultHtml += `<div class="alert alert-warning mt-2">
                <strong>⚠️ Soal ${i+1}: Belum dijawab</strong><br>
                📖 Jawaban benar: ${quizzes[i].correct_answer}
            </div>`;
        }
    }
    
    const finalScore = correctCount * 10;
    resultHtml = `<div class="text-center"><h2>🏆 Skor Akhir: ${finalScore} / ${quizzes.length * 10} 🏆</h2>
    <p>Jawaban benar: ${correctCount} dari ${quizzes.length} soal</p>
    ${resultHtml}
    <div class="text-center mt-4">
        <button class="btn btn-primary" onclick="closeModal()">Tutup</button>
        <button class="btn btn-success" onclick="location.reload()">Ulang Quiz</button>
    </div></div>`;
    
    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    const modal = document.createElement('div');
    modal.className = 'result-modal';
    modal.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:white;border-radius:30px;padding:30px;z-index:1000;width:90%;max-width:500px;box-shadow:0 20px 40px rgba(0,0,0,0.3);';
    modal.innerHTML = resultHtml;
    document.body.appendChild(overlay);
    document.body.appendChild(modal);
    
    overlay.onclick = () => { modal.remove(); overlay.remove(); };
    
    fetch('/quiz/save-score', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ score: finalScore })
    });
}

function closeModal() {
    document.querySelector('.overlay')?.remove();
    document.querySelector('.result-modal')?.remove();
}

renderQuestions();
</script>
@endsection