@extends('layouts.app')

@section('content')
<style>
    .login-container {
        max-width: 500px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .login-card {
        background: white;
        border-radius: 30px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        animation: fadeInUp 0.6s ease;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .logo-area {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .logo-img {
        width: 80px;
        margin-bottom: 15px;
        animation: bounce 2s ease-in-out infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    
    .logo-text {
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .title {
        text-align: center;
        margin-bottom: 25px;
    }
    
    .title h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
    }
    
    .title p {
        color: #666;
        font-size: 0.85rem;
    }
    
    /* Role Selection Styles */
    .role-container {
        margin-bottom: 25px;
    }
    
    .role-card {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }
    
    .role-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .role-card.active {
        border: 3px solid #FF9800;
        background: linear-gradient(135deg, #FF9800 0%, #FFE66D 100%);
        color: white;
    }
    
    .role-image {
        width: 50px;
        height: 50px;
        object-fit: contain;
        margin-bottom: 10px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
    
    .role-title {
        font-size: 1.1rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .role-card small {
        font-size: 0.7rem;
        opacity: 0.8;
    }
    
    .input-group-custom {
        margin-bottom: 20px;
    }
    
    .input-group-custom label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        color: #333;
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i.input-left-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        font-size: 1rem;
    }
    
    .input-group-custom input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        font-size: 1rem;
        transition: all 0.3s;
        background: white;
        color: #333;
    }
    
    .input-group-custom input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
    }
    
    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #667eea;
        z-index: 10;
    }
    
    .checkbox-group {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: #666;
    }
    
    .checkbox-group input {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #667eea;
    }
    
    .forgot-link {
        color: #667eea;
        text-decoration: none;
        font-size: 0.85rem;
    }
    
    .forgot-link:hover {
        text-decoration: underline;
    }
    
    .btn-login {
        width: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 14px;
        border-radius: 15px;
        color: white;
        font-weight: bold;
        font-size: 1rem;
        transition: all 0.3s;
        cursor: pointer;
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .register-link {
        text-align: center;
        margin-top: 20px;
        color: #666;
    }
    
    .register-link a {
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
    }
    
    .register-link a:hover {
        text-decoration: underline;
    }
    
    .alert-custom {
        border-radius: 15px;
        padding: 12px 15px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .alert-custom.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-custom.error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .login-hint {
        font-size: 0.75rem;
        margin-top: 5px;
        display: block;
    }
    
    .bounce-effect {
        animation: btnBounce 0.3s ease;
    }
    
    @keyframes btnBounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(0.98); }
    }
    
    /* Responsive */
    @media (max-width: 576px) {
        .login-card {
            padding: 25px 20px;
        }
        
        .title h2 {
            font-size: 1.3rem;
        }
        
        .logo-img {
            width: 60px;
        }
        
        .logo-text {
            font-size: 1.2rem;
        }
        
        .checkbox-group {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .role-card {
            padding: 15px;
        }
        
        .role-image {
            width: 40px;
            height: 40px;
        }
        
        .role-title {
            font-size: 0.9rem;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <!-- LOGO AREA -->
        <div class="logo-area">
            <img src="{{ asset('images/logo.png') }}" alt="Lung Hero Kids Logo" class="logo-img" 
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
            <div class="logo-text">Lung Hero Kids</div>
        </div>
        
        <!-- Title -->
        <div class="title">
            <h2>Halo, Pahlawan Paru-Paru</h2>
            <p>Silakan pilih role dan login untuk melanjutkan</p>
        </div>
        
        <!-- Alert Messages -->
        @if(session('status'))
            <div class="alert-custom success">
                <i class="fas fa-check-circle"></i>
                {{ session('status') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert-custom error">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('error') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert-custom error">
                <i class="fas fa-exclamation-triangle"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif
        
        <!-- Pilihan Role dengan Gambar -->
        <div class="role-container">
            <div class="row">
                <div class="col-6">
                    <div class="role-card text-center" id="roleStudent" onclick="selectRole('student')">
                        <img src="{{ asset('images/siswa.png') }}" class="role-image" alt="Siswa"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <div class="role-title">Siswa</div>
                        <small>Login sebagai siswa</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="role-card text-center" id="roleAdmin" onclick="selectRole('admin')">
                        <img src="{{ asset('images/guru.png') }}" class="role-image" alt="Guru"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <div class="role-title">Admin/Guru</div>
                        <small>Login sebagai guru</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            <input type="hidden" name="role" id="roleInput" value="student">
            
            <!-- Username / NIS -->
            <div class="input-group-custom">
                <label for="login" id="loginLabel">
                    <i class="fas fa-user"></i> NIS (Nomor Induk Siswa)
                </label>
                <div class="input-icon">
                    <i class="fas fa-user input-left-icon"></i>
                    <input id="login" type="text" name="login" value="{{ old('login') }}" 
                           placeholder="Masukkan NIS atau Email" required autofocus>
                </div>
                <small class="login-hint text-muted" id="loginHint">
                    <i class="fas fa-info-circle"></i> Masukkan NIS untuk siswa, Email untuk admin/guru
                </small>
            </div>
            
            <!-- Password -->
            <div class="input-group-custom">
                <label for="password">
                    <i class="fas fa-lock"></i> Kata Sandi
                </label>
                <div class="input-icon">
                    <i class="fas fa-lock input-left-icon"></i>
                    <input id="password" type="password" name="password" 
                           placeholder="Masukkan kata sandi" required>
                    <span class="password-toggle" id="passwordToggle">
                        <i class="fas fa-eye-slash"></i>
                    </span>
                </div>
            </div>
            
            <!-- Remember Me & Forgot Password -->
            <div class="checkbox-group">
                <label for="remember_me">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Ingat saya</span>
                </label>
                
                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        <i class="fas fa-key"></i> Lupa kata sandi?
                    </a>
                @endif
            </div>
            
            <!-- Login Button -->
            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
            </button>
        </form>
        
        <!-- Register Link -->
        <div class="register-link">
            Belum punya akun? 
            <a href="{{ route('register') }}">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
        </div>
    </div>
</div>

<script>
    // Password visibility toggle
    const passwordToggle = document.getElementById('passwordToggle');
    const passwordInput = document.getElementById('password');
    
    if (passwordToggle && passwordInput) {
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
        });
    }
    
    // Role selection function
    function selectRole(role) {
        const studentCard = document.getElementById('roleStudent');
        const adminCard = document.getElementById('roleAdmin');
        const roleInput = document.getElementById('roleInput');
        const loginLabel = document.getElementById('loginLabel');
        const loginHint = document.getElementById('loginHint');
        const loginField = document.getElementById('login');
        
        if(role === 'student') {
            studentCard.classList.add('active');
            adminCard.classList.remove('active');
            roleInput.value = 'student';
            loginLabel.innerHTML = '<i class="fas fa-user"></i> NIS (Nomor Induk Siswa)';
            loginHint.innerHTML = '<i class="fas fa-info-circle"></i> Masukkan NIS untuk login sebagai siswa';
            loginField.placeholder = 'Masukkan NIS (Nomor Induk Siswa)';
        } else {
            adminCard.classList.add('active');
            studentCard.classList.remove('active');
            roleInput.value = 'admin';
            loginLabel.innerHTML = '<i class="fas fa-envelope"></i> Email';
            loginHint.innerHTML = '<i class="fas fa-info-circle"></i> Masukkan Email untuk login sebagai admin/guru';
            loginField.placeholder = 'Masukkan Email admin/guru';
        }
    }
    
    // Set default student active
    document.getElementById('roleStudent').classList.add('active');
    
    // Add bounce effect to login button
    const loginBtn = document.getElementById('loginBtn');
    if (loginBtn) {
        loginBtn.addEventListener('click', function(e) {
            this.classList.add('bounce-effect');
            setTimeout(() => this.classList.remove('bounce-effect'), 300);
        });
    }
    
    // Add bounce effect to logo on click
    const logo = document.querySelector('.logo-img');
    if (logo) {
        logo.addEventListener('click', function() {
            this.style.animation = 'none';
            setTimeout(() => {
                this.style.animation = 'bounce 0.5s ease';
            }, 10);
            setTimeout(() => {
                this.style.animation = 'bounce 2s ease-in-out infinite';
            }, 500);
        });
    }
    
    // Auto focus on login field
    const loginField = document.getElementById('login');
    if (loginField) {
        loginField.focus();
    }
    
    // Demo credentials hint (for development)
    console.log('Demo credentials: Siswa (NIS: 12345) atau Admin (Email: admin@guru.com) | Password: password123');
</script>
@endsection