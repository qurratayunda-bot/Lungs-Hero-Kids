<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserScore;
use App\Models\Education;
use App\Models\Quiz;
use App\Models\Badge;
use App\Models\UserBadge;
use App\Models\SymptomGame;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik dasar
        $totalUsers = User::count();
        $totalEducations = Education::count();
        $totalQuizzes = Quiz::count();
        $totalBadges = Badge::count();
        $totalSymptoms = SymptomGame::count();
        $totalBadgesAwarded = UserBadge::count();
        $averageScore = UserScore::avg('total_score') ?? 0;
        
        // Chart data: user registrations per day (last 7 days)
        $userRegistrations = User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        $chartLabels = $userRegistrations->pluck('date');
        $chartData = $userRegistrations->pluck('total');
        
        // Score distribution data
        $scoreDistribution = [
            UserScore::where('total_score', '<', 50)->count(),
            UserScore::whereBetween('total_score', [50, 100])->count(),
            UserScore::whereBetween('total_score', [101, 200])->count(),
            UserScore::where('total_score', '>', 200)->count(),
        ];
        
        // Top 5 users
        $topUsers = UserScore::with('user')
            ->orderBy('total_score', 'desc')
            ->take(5)
            ->get();
        
        // Recent activities
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        $recentScores = UserScore::with('user')->orderBy('updated_at', 'desc')->take(5)->get();
        
        // Game statistics
        $totalGamesPlayed = UserScore::sum('quiz_completed'); // approximate
        $totalPuzzleScore = DB::table('user_scores')->sum('total_score');
        
        return view('admin.dashboard', compact(
            'totalUsers', 'totalEducations', 'totalQuizzes', 'totalBadges', 'totalSymptoms',
            'totalBadgesAwarded', 'averageScore', 'topUsers',
            'chartLabels', 'chartData', 'recentUsers', 'recentScores',
            'scoreDistribution', 'totalGamesPlayed', 'totalPuzzleScore'
        ));
    }
}