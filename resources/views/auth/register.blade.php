@extends('layouts.app')

@section('content')
<style>
    .register-card {
        background: white;
        border-radius: 30px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin: 20px 0;
        transition: transform 0.3s;
    }
    
    .register-card:hover {
        transform: translateY(-5px);
    }
    
    .register-header {
        text-align: center;
        margin-bottom: 25px;
    }
    
    .register-header img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 10px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    
    .register-header h2 {
        font-size: 1.8rem;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .register-header p {
        color: #666;
        font-size: 0.9rem;
    }
    
    /* Role Selector Styles */
    .role-selector {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .role-option {
        flex: 1;
        text-align: center;
        padding: 20px;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid #e0e0e0;
        background: #f9f9f9;
    }
    
    .role-option:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .role-option.selected {
        border-color: #667eea;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .role-image {
        width: 60px;
        height: 60px;
        object-fit: contain;
        display: block;
        margin: 0 auto 10px;
    }
    
    .role-option.selected .role-image {
        filter: brightness(0) invert(1);
    }
    
    .role-title {
        font-size: 1rem;
        font-weight: bold;
    }
    
    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    
    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.2);
    }
    
    .btn-register {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: bold;
        font-size: 1rem;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        color: white;
    }
    
    .alert-danger {
        border-radius: 12px;
        border: none;
        background: #fee2e2;
        color: #c62828;
        padding: 12px 15px;
        margin-bottom: 20px;
    }
    
    .alert-danger ul {
        margin: 0;
        padding-left: 20px;
    }
    
    .text-danger {
        color: #dc3545;
    }
    
    .text-muted {
        color: #6c757d !important;
    }
    
    .small-text {
        font-size: 0.75rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .register-card {
            padding: 20px;
        }
        .register-header h2 {
            font-size: 1.5rem;
        }
        .register-header img {
            width: 60px;
            height: 60px;
        }
        .form-control {
            padding: 10px 12px;
        }
        .role-selector {
            gap: 10px;
        }
        .role-option {
            padding: 15px;
        }
        .role-image {
            width: 50px;
            height: 50px;
        }
        .role-title {
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 480px) {
        .register-card {
            padding: 15px;
        }
        .register-header h2 {
            font-size: 1.3rem;
        }
        .btn-register {
            padding: 10px;
        }
        .role-selector {
            flex-direction: column;
        }
        .role-option {
            padding: 12px;
        }
        .role-image {
            width: 45px;
            height: 45px;
        }
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="register-card">
                <div class="register-header">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Lung Hero Kids"
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                    <h2>Daftar Akun</h2>
                    <p>Jadi Pahlawan Paru-Paru sekarang!</p>
                </div>
                
                <!-- Pilihan Role dengan gambar -->
                <div class="role-selector">
                    <div class="role-option" id="roleStudentRegister" onclick="selectRoleRegister('student')">
                        <img src="{{ asset('images/siswa.png') }}" class="role-image" alt="Siswa"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <div class="role-title">Daftar sebagai Siswa</div>
                    </div>
                    <div class="role-option" id="roleAdminRegister" onclick="selectRoleRegister('admin')">
                        <img src="{{ asset('images/guru.png') }}" class="role-image" alt="Guru"
                             onerror="this.src='https://cdn-icons-png.flaticon.com/512/3209/3209265.png'">
                        <div class="role-title">Daftar sebagai Admin/Guru</div>
                    </div>
                </div>
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="role" id="roleRegisterInput" value="student">
                    
                    <!-- Form untuk Siswa -->
                    <div id="studentForm" class="form-section">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-id-card text-primary"></i> NIS (Nomor Induk Siswa) <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nis" class="form-control" value="{{ old('nis') }}" required>
                            <small class="text-muted small-text">Masukkan nomor induk siswa dari sekolah</small>
                            @error('nis')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user text-primary"></i> Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-smile text-primary"></i> Nama Panggilan <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="student_name" class="form-control" value="{{ old('student_name') }}" required>
                            <small class="text-muted small-text">Nama yang akan dipanggil oleh Dr. Faeza</small>
                            @error('student_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-envelope text-primary"></i> Email (opsional)
                            </label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                            <small class="text-muted small-text">Email bisa dikosongkan</small>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt text-primary"></i> Usia <span class="text-danger">*</span>
                            </label>
                            <select name="age" class="form-control" required>
                                <option value="">Pilih Usia</option>
                                @for($i=4; $i<=12; $i++)
                                    <option value="{{ $i }}" {{ old('age') == $i ? 'selected' : '' }}>{{ $i }} tahun</option>
                                @endfor
                            </select>
                            @error('age')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-venus-mars text-primary"></i> Jenis Kelamin <span class="text-danger">*</span>
                            </label>
                            <select name="gender" class="form-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Form untuk Admin/Guru -->
                    <div id="adminForm" class="form-section" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user text-primary"></i> Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="admin_name" class="form-control" value="{{ old('admin_name') }}" required>
                            @error('admin_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-envelope text-primary"></i> Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            <small class="text-muted small-text">Email untuk login admin</small>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-key text-primary"></i> Kode Admin <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="admin_code" class="form-control" placeholder="Masukkan kode admin" required>
                            <small class="text-muted small-text">Kode admin: <strong>ADMIN2026</strong></small>
                            @error('admin_code')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Password (Sama untuk kedua role) -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-lock text-primary"></i> Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" name="password" class="form-control" required>
                        <small class="text-muted small-text">Minimal 6 karakter</small>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Konfirmasi Password -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-check-circle text-primary"></i> Konfirmasi Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-register w-100">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-decoration-none">
                        <i class="fas fa-sign-in-alt"></i> Sudah punya akun? Login di sini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function selectRoleRegister(role) {
        const studentOption = document.getElementById('roleStudentRegister');
        const adminOption = document.getElementById('roleAdminRegister');
        const studentForm = document.getElementById('studentForm');
        const adminForm = document.getElementById('adminForm');
        const roleInput = document.getElementById('roleRegisterInput');
        
        if(role === 'student') {
            studentOption.classList.add('selected');
            adminOption.classList.remove('selected');
            studentForm.style.display = 'block';
            adminForm.style.display = 'none';
            roleInput.value = 'student';
            
            // Set required attributes untuk field siswa
            document.querySelectorAll('#studentForm input, #studentForm select').forEach(field => {
                if(field.name !== 'email') {
                    field.setAttribute('required', 'required');
                }
            });
            document.querySelectorAll('#adminForm input').forEach(field => {
                field.removeAttribute('required');
            });
        } else {
            adminOption.classList.add('selected');
            studentOption.classList.remove('selected');
            adminForm.style.display = 'block';
            studentForm.style.display = 'none';
            roleInput.value = 'admin';
            
            // Set required attributes untuk field admin
            document.querySelectorAll('#adminForm input').forEach(field => {
                field.setAttribute('required', 'required');
            });
            document.querySelectorAll('#studentForm input, #studentForm select').forEach(field => {
                field.removeAttribute('required');
            });
        }
    }
    
    // Set default student selected
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('roleStudentRegister').classList.add('selected');
    });
</script>
@endsection