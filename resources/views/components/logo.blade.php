<div class="logo-container">
    <svg width="60" height="60" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
        <!-- Perisai -->
        <path d="M50 10 L85 25 L85 50 C85 70 70 85 50 95 C30 85 15 70 15 50 L15 25 Z" 
              fill="#36C5F0" stroke="#4CAF50" stroke-width="2">
            <animate attributeName="opacity" values="1;0.8;1" dur="2s" repeatCount="indefinite"/>
        </path>
        <!-- Paru-paru di dalam perisai -->
        <path d="M35 45 Q30 35 35 30 Q40 25 45 35 Q50 45 50 50 Q50 45 55 35 Q60 25 65 30 Q70 35 65 45 Q60 55 50 60 Q40 55 35 45 Z" 
              fill="white" stroke="#4CAF50" stroke-width="1.5"/>
        <!-- Jubah superhero -->
        <path d="M35 65 L50 80 L65 65" fill="#FF9800" opacity="0.8"/>
        <!-- Bintang -->
        <polygon points="50,20 53,27 60,27 54,32 56,39 50,35 44,39 46,32 40,27 47,27" 
                 fill="#FFE66D"/>
        <!-- Senyum -->
        <path d="M42 40 Q50 48 58 40" stroke="white" stroke-width="2" fill="none" stroke-linecap="round"/>
    </svg>
    <div class="logo-text">
        <span class="logo-title">Lung Hero Kids</span>
        <span class="logo-tagline">Belajar, Bermain, Menjadi Pahlawan</span>
    </div>
</div>

<style>
    .logo-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .logo-text {
        display: flex;
        flex-direction: column;
    }
    .logo-title {
        font-size: 1.3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #36C5F0, #4CAF50, #FF9800);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .logo-tagline {
        font-size: 0.7rem;
        color: #FFE66D;
        letter-spacing: 1px;
    }
    @media (max-width: 768px) {
        .logo-title { font-size: 1rem; }
        .logo-tagline { font-size: 0.6rem; }
        svg { width: 40px; height: 40px; }
    }
</style>