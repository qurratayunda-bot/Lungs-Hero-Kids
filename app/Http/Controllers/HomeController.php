<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Quiz;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $totalEducations = Education::count();
        $totalQuizzes = Quiz::count();
        $totalUsers = User::count();
        
        return view('home', compact('totalEducations', 'totalQuizzes', 'totalUsers'));
    }
}