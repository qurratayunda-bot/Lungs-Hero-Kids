<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    // Google Login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }
    
    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            $findUser = User::where('email', $user->getEmail())->first();
            
            if($findUser) {
                Auth::login($findUser);
            } else {
                $newUser = User::create([
                    'name' => $user->getName(),
                    'email' => $user->getEmail(),
                    'password' => bcrypt(Str::random(16)),
                ]);
                Auth::login($newUser);
            }
            return redirect('/dashboard')->with('success', 'Selamat datang di Lung Hero Kids!');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Login Google gagal! Silakan coba lagi.');
        }
    }
    
    // Facebook Login
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }
    
    public function handleFacebookCallback()
    {
        try {
            $user = Socialite::driver('facebook')->user();
            $findUser = User::where('email', $user->getEmail())->first();
            
            if($findUser) {
                Auth::login($findUser);
            } else {
                $newUser = User::create([
                    'name' => $user->getName(),
                    'email' => $user->getEmail(),
                    'password' => bcrypt(Str::random(16)),
                ]);
                Auth::login($newUser);
            }
            return redirect('/dashboard')->with('success', 'Selamat datang di Lung Hero Kids!');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Login Facebook gagal! Silakan coba lagi.');
        }
    }
}