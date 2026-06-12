<?php

namespace App\Http\Controllers;

use App\Models\UserScore;
use App\Models\UserBadge;
use App\Models\Quiz;
use App\Models\Education;
use App\Models\Badge;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display student dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $user = Auth::user();
        $score = UserScore::where('user_id', $user->id)->first();
        $badgeCount = UserBadge::where('user_id', $user->id)->count();
        $totalBadges = Badge::count();
        $quizzes = Quiz::count();
        $educations = Education::count();
        
        // Hitung level berdasarkan total score
        $currentLevel = floor(($score->total_score ?? 0) / 100) + 1;
        $nextLevelScore = $currentLevel * 100;
        $currentScore = $score->total_score ?? 0;
        $progressToNext = min(100, ($currentScore / $nextLevelScore) * 100);
        $pointsNeeded = $nextLevelScore - $currentScore;
        
        return view('student.dashboard', compact(
            'user', 'score', 'badgeCount', 'totalBadges', 
            'quizzes', 'educations', 'currentLevel', 'nextLevelScore', 
            'currentScore', 'progressToNext', 'pointsNeeded'
        ));
    }
    
    /**
     * Display quiz page for student.
     *
     * @return \Illuminate\View\View
     */
    public function quiz()
    {
        $quizzes = Quiz::all();
        $userScore = UserScore::where('user_id', Auth::id())->first();
        return view('student.quiz', compact('quizzes', 'userScore'));
    }
    
    /**
     * Display games page for student.
     *
     * @return \Illuminate\View\View
     */
    public function games()
    {
        return view('student.games');
    }
    
    /**
     * Display reward/badge page for student.
     *
     * @return \Illuminate\View\View
     */
    public function reward()
    {
        $badges = Badge::orderBy('required_score', 'asc')->get();
        $userBadges = UserBadge::where('user_id', Auth::id())->pluck('badge_id')->toArray();
        $userScore = UserScore::where('user_id', Auth::id())->first();
        $totalScore = $userScore->total_score ?? 0;
        
        return view('student.reward', compact('badges', 'userBadges', 'totalScore'));
    }
    
    /**
     * Display leaderboard for student.
     *
     * @return \Illuminate\View\View
     */
    public function leaderboard()
    {
        $topUsers = UserScore::with('user')
            ->orderBy('total_score', 'desc')
            ->take(10)
            ->get();
        
        $currentUserScore = UserScore::where('user_id', Auth::id())->first();
        $currentUserRank = UserScore::where('total_score', '>', $currentUserScore->total_score ?? 0)->count() + 1;
        $isInTop10 = false;
        
        foreach ($topUsers as $user) {
            if ($user->user_id == Auth::id()) {
                $isInTop10 = true;
                break;
            }
        }
        
        return view('student.leaderboard', compact('topUsers', 'currentUserRank', 'isInTop10', 'currentUserScore'));
    }
    
    /**
     * Display student profile.
     *
     * @return \Illuminate\View\View
     */
    public function profile()
    {
        $user = Auth::user();
        $score = UserScore::where('user_id', $user->id)->first();
        $badgeCount = UserBadge::where('user_id', $user->id)->count();
        $totalBadges = Badge::count();
        $recentBadges = UserBadge::with('badge')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
        
        // Level system
        $currentLevel = floor(($score->total_score ?? 0) / 100) + 1;
        $nextLevelScore = $currentLevel * 100;
        $currentScore = $score->total_score ?? 0;
        $progressToNext = min(100, ($currentScore / $nextLevelScore) * 100);
        $pointsNeeded = $nextLevelScore - $currentScore;
        
        return view('student.profile', compact(
            'user', 'score', 'badgeCount', 'totalBadges', 'recentBadges',
            'currentLevel', 'nextLevelScore', 'currentScore', 'progressToNext', 'pointsNeeded'
        ));
    }
    
    /**
     * Get student statistics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStats()
    {
        $userScore = UserScore::where('user_id', Auth::id())->first();
        $badgeCount = UserBadge::where('user_id', Auth::id())->count();
        $totalBadges = Badge::count();
        
        $currentLevel = floor(($userScore->total_score ?? 0) / 100) + 1;
        $nextLevelScore = $currentLevel * 100;
        $currentScore = $userScore->total_score ?? 0;
        $progressToNext = min(100, ($currentScore / $nextLevelScore) * 100);
        
        return response()->json([
            'success' => true,
            'total_score' => $currentScore,
            'level' => $currentLevel,
            'badges_earned' => $badgeCount,
            'total_badges' => $totalBadges,
            'progress_to_next_level' => round($progressToNext, 2),
            'points_to_next_level' => $nextLevelScore - $currentScore
        ]);
    }
}