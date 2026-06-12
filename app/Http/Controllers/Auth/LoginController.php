<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:student,admin',
        ], [
            'login.required' => 'NIS/Email wajib diisi',
            'password.required' => 'Password wajib diisi',
            'role.required' => 'Role wajib dipilih',
            'role.in' => 'Role tidak valid',
        ]);
        
        $login = $request->login;
        $role = $request->role;
        $password = $request->password;
        
        if ($role === 'student') {
            // ==========================================
            // SISWA LOGIN DENGAN NIS
            // ==========================================
            
            // Cek apakah NIS terdaftar
            $user = User::where('nis', $login)->first();
            
            if (!$user) {
                return back()->withErrors([
                    'login' => 'NIS tidak ditemukan. Silakan daftar terlebih dahulu.',
                ])->onlyInput('login');
            }
            
            // Cek password
            if (!Auth::attempt(['nis' => $login, 'password' => $password], $request->remember)) {
                return back()->withErrors([
                    'login' => 'Password salah.',
                ])->onlyInput('login');
            }
        } else {
            // ==========================================
            // ADMIN LOGIN DENGAN EMAIL
            // ==========================================
            
            // Cek apakah email terdaftar sebagai admin
            $user = User::where('email', $login)->where('is_admin', true)->first();
            
            if (!$user) {
                return back()->withErrors([
                    'login' => 'Email tidak ditemukan atau bukan akun admin.',
                ])->onlyInput('login');
            }
            
            // Cek password
            if (!Auth::attempt(['email' => $login, 'password' => $password], $request->remember)) {
                return back()->withErrors([
                    'login' => 'Password salah.',
                ])->onlyInput('login');
            }
        }
        
        // Regenerate session untuk keamanan
        $request->session()->regenerate();
        
        // Redirect berdasarkan role
        if ($user->is_admin) {
            return redirect()->intended('/admin/dashboard');
        }
        
        return redirect()->intended('/student/dashboard');
    }
    
    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}