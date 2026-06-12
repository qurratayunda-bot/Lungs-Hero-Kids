<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }
    
    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $role = $request->role;
        
        if ($role === 'student') {
            // ==========================================
            // VALIDASI UNTUK SISWA
            // ==========================================
            $request->validate([
                'nis' => ['required', 'string', 'max:20', 'unique:users'],
                'name' => ['required', 'string', 'max:255'],
                'student_name' => ['required', 'string', 'max:255'],
                'email' => ['nullable', 'email', 'max:255', 'unique:users'],
                'age' => ['required', 'integer', 'min:4', 'max:12'],
                'gender' => ['required', 'string', 'in:Laki-laki,Perempuan'],
                'password' => ['required', 'confirmed', 'min:6'],
            ], [
                // Custom error messages untuk siswa
                'nis.required' => 'NIS wajib diisi',
                'nis.unique' => 'NIS sudah terdaftar',
                'nis.max' => 'NIS maksimal 20 karakter',
                'name.required' => 'Nama lengkap wajib diisi',
                'student_name.required' => 'Nama panggilan wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'age.required' => 'Usia wajib dipilih',
                'age.min' => 'Usia minimal 4 tahun',
                'age.max' => 'Usia maksimal 12 tahun',
                'gender.required' => 'Jenis kelamin wajib dipilih',
                'gender.in' => 'Jenis kelamin tidak valid',
                'password.required' => 'Password wajib diisi',
                'password.confirmed' => 'Konfirmasi password tidak cocok',
                'password.min' => 'Password minimal 6 karakter',
            ]);
            
            // Handle email kosong -> set menjadi null
            $email = $request->email;
            if (empty($email)) {
                $email = null;
            }
            
            // Buat user baru sebagai siswa
            $user = User::create([
                'nis' => $request->nis,
                'name' => $request->name,
                'student_name' => $request->student_name,
                'email' => $email,  // Bisa null
                'age' => $request->age,
                'gender' => $request->gender,
                'is_admin' => false,
                'password' => Hash::make($request->password),
            ]);
        } else {
            // ==========================================
            // VALIDASI UNTUK ADMIN/GURU
            // ==========================================
            $request->validate([
                'admin_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'admin_code' => ['required', 'string', 'in:ADMIN2026'],
                'password' => ['required', 'confirmed', 'min:6'],
            ], [
                // Custom error messages untuk admin
                'admin_name.required' => 'Nama lengkap wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'admin_code.required' => 'Kode admin wajib diisi',
                'admin_code.in' => 'Kode admin salah. Kode yang benar adalah ADMIN2026',
                'password.required' => 'Password wajib diisi',
                'password.confirmed' => 'Konfirmasi password tidak cocok',
                'password.min' => 'Password minimal 6 karakter',
            ]);
            
            // Buat user baru sebagai admin
            $user = User::create([
                'name' => $request->admin_name,
                'student_name' => $request->admin_name,
                'email' => $request->email,
                'is_admin' => true,
                'password' => Hash::make($request->password),
                // Field opsional untuk admin
                'nis' => null,
                'age' => null,
                'gender' => null,
            ]);
        }
        
        // Trigger registered event
        event(new Registered($user));
        
        // Login user setelah registrasi
        Auth::login($user);
        
        // Redirect berdasarkan role
        if ($user->is_admin) {
            return redirect()->intended('/admin/dashboard');
        }
        
        return redirect()->intended('/student/dashboard');
    }
}