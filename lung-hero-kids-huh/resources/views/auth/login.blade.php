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
    
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 25px 0 20px;
    }
    
    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .divider span {
        padding: 0 15px;
        color: #999;
        font-size: 0.85rem;
    }
    
    .social-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-bottom: 25px;
    }
    
    .social-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px;
        border-radius: 15px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }
    
    .social-btn:hover {
        transform: translateY(-2px);
    }
    
    .social-btn.google {
        background: #db4437;
        color: white;
    }
    
    .social-btn.facebook {
        background: #4267B2;
        color: white;
    }
    
    .social-btn i {
        font-size: 1.1rem;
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
    
    .info-parent {
        background: linear-gradient(135deg, #e8f0fe 0%, #dde4f5 100%);
        border-radius: 15px;
        padding: 15px;
        margin-top: 25px;
        text-align: center;
    }
    
    .info-parent p {
        margin: 0;
        font-size: 0.8rem;
        color: #4a5568;
    }
    
    .info-parent i {
        color: #667eea;
        margin-right: 8px;
    }
    
    .bounce-effect {
        animation: btnBounce 0.3s ease;
    }
    
    @keyframes btnBounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(0.98); }
    }
    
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
        
        .social-buttons {
            flex-direction: column;
            gap: 10px;
        }
        
        .checkbox-group {
            flex-direction: column;
            align-items: flex-start;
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
            <p>Masuk untuk melanjutkan petualanganmu bersama Dr. Faeza Pulmo</p>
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
        
        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <!-- Email Address -->
            <div class="input-group-custom">
                <label for="email">
                    <i class="fas fa-envelope"></i> Alamat Email
                </label>
                <div class="input-icon">
                    <i class="fas fa-envelope input-left-icon"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" 
                           placeholder="contoh@email.com" required autofocus>
                </div>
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
                        <i class="fas fa-key"></i> Lupa kata sandi
                    </a>
                @endif
            </div>
            
            <!-- Login Button -->
            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
            </button>
        </form>
        
        <!-- Divider -->
        <div class="divider">
            <span>atau masuk dengan</span>
        </div>
        
        <!-- Social Login Buttons -->
        <div class="social-buttons">
            <a href="{{ route('google.login') }}" class="social-btn google">
                <i class="fab fa-google"></i> Google
            </a>
            <a href="{{ route('facebook.login') }}" class="social-btn facebook">
                <i class="fab fa-facebook-f"></i> Facebook
            </a>
        </div>
        
        <!-- Register Link -->
        <div class="register-link">
            Belum punya akun? 
            <a href="{{ route('register') }}">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
        </div>
        
        <!-- Info for parents -->
        <div class="info-parent">
            <i class="fas fa-users"></i>
            <strong>Untuk Orang Tua</strong>
            <p class="mt-2">
                <i class="fas fa-shield-alt"></i> Aman untuk anak-anak<br>
                <i class="fas fa-chart-line"></i> Pantau progress belajar anak<br>
                <i class="fas fa-lungs"></i> Belajar kesehatan paru-paru dengan menyenangkan
            </p>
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
    
    // Auto focus on email field
    const emailField = document.getElementById('email');
    if (emailField) {
        emailField.focus();
    }
    
    // Demo credentials hint
    console.log('Demo credentials: admin@lunghero.com / password123');
</script>
@endsection