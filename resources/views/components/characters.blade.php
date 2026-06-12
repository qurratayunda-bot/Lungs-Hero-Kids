<!-- Karakter Dr. Faeza Pulmo -->
<div class="character-card text-center" id="dr-pulmo">
    <div class="character-avatar doctor-avatar">
        <div class="avatar-circle-doctor">
            <i class="fas fa-user-md fa-3x"></i>
        </div>
        <span class="character-name">👨‍⚕️ Dr. Faeza Pulmo</span>
    </div>
    <div class="character-quote">
        <i class="fas fa-quote-left"></i> "Ayo Hero, kita pelajari rahasia paru-paru sehat!" <i class="fas fa-quote-right"></i>
    </div>
</div>

<!-- Karakter Nadira Aero (AI Assistant) -->
<div class="character-card text-center" id="nadira-aero">
    <div class="character-avatar ai-avatar">
        <div class="avatar-circle-ai">
            <i class="fas fa-robot fa-3x"></i>
        </div>
        <span class="character-name">🤖 Nadira Aero</span>
    </div>
    <div class="character-quote ai-quote">
        <i class="fas fa-quote-left"></i> "Halo Hero! Aku siap menjawab pertanyaanmu kapan saja!" <i class="fas fa-quote-right"></i>
    </div>
</div>

<style>
    .character-card {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 20px;
        padding: 20px;
        margin: 10px;
        transition: transform 0.3s;
    }
    .character-card:hover {
        transform: translateY(-5px);
    }
    .avatar-circle-doctor {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #36C5F0 0%, #4CAF50 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        color: white;
    }
    .avatar-circle-ai {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        color: white;
    }
    .character-name {
        font-weight: bold;
        display: block;
        margin-top: 10px;
    }
    .character-quote {
        font-size: 0.9rem;
        font-style: italic;
        color: #666;
        margin-top: 10px;
        padding: 10px;
        background: rgba(255,255,255,0.8);
        border-radius: 15px;
    }
    .ai-quote {
        background: rgba(102, 126, 234, 0.1);
    }
</style>