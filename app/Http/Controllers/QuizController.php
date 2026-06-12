<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\UserScore;
use App\Models\Badge;
use App\Models\UserBadge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class QuizController extends Controller
{
    /**
     * Display quiz index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $quizzes = Quiz::all();
        $userScore = null;
        
        if (Auth::check()) {
            $userScore = UserScore::where('user_id', Auth::id())->first();
        }
        
        return view('quiz.index', compact('quizzes', 'userScore'));
    }
    
    /**
     * Check answer for a specific quiz question.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkAnswer(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $userAnswer = $request->input('answer');
        $isCorrect = ($userAnswer == $quiz->correct_answer);
        
        if (Auth::check() && $isCorrect) {
            $userScore = UserScore::firstOrCreate(
                ['user_id' => Auth::id()],
                ['total_score' => 0, 'quiz_completed' => 0]
            );
            $userScore->total_score += $quiz->points;
            $userScore->quiz_completed += 1;
            $userScore->save();
            
            // Cek dan berikan badge berdasarkan skor
            $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
            $this->checkLevelUp(Auth::id(), $userScore->total_score);
        }
        
        return response()->json([
            'correct' => $isCorrect,
            'correct_answer' => $quiz->correct_answer,
            'explanation' => $isCorrect ? '🎉 Hebat! Jawabanmu benar! +' . $quiz->points . ' poin' : '😢 Yah, jawabanmu salah. Jawaban yang benar adalah ' . $quiz->correct_answer . '. Yuk belajar lagi!'
        ]);
    }
    
    /**
     * Save quiz score from multiple questions.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveScore(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }
            
            $request->validate([
                'score' => 'required|integer|min:0'
            ]);
            
            $score = $request->input('score', 0);
            
            $userScore = UserScore::firstOrCreate(
                ['user_id' => Auth::id()],
                ['total_score' => 0, 'quiz_completed' => 0]
            );
            
            $oldLevel = $this->getLevel($userScore->total_score);
            $userScore->total_score += $score;
            $userScore->quiz_completed += 1;
            $userScore->save();
            
            $newLevel = $this->getLevel($userScore->total_score);
            
            // Cek level up dan berikan badge
            $levelUp = ($newLevel > $oldLevel);
            $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
            
            return response()->json([
                'success' => true,
                'message' => 'Skor berhasil disimpan!',
                'total_score' => $userScore->total_score,
                'level' => $newLevel,
                'level_up' => $levelUp
            ]);
            
        } catch (\Exception $e) {
            Log::error('Save quiz score error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan skor. Silakan coba lagi.'
            ], 500);
        }
    }
    
    /**
     * Check and award badges based on user's total score.
     *
     * @param int $userId
     * @param int $totalScore
     * @return array
     */
    private function checkAndAwardBadges($userId, $totalScore)
    {
        $newBadges = [];
        $badges = Badge::all();
        
        foreach ($badges as $badge) {
            $hasBadge = UserBadge::where('user_id', $userId)
                                 ->where('badge_id', $badge->id)
                                 ->exists();
            
            if (!$hasBadge && $totalScore >= $badge->required_score) {
                UserBadge::create([
                    'user_id' => $userId,
                    'badge_id' => $badge->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $newBadges[] = [
                    'id' => $badge->id,
                    'name' => $badge->name,
                    'description' => $badge->description
                ];
            }
        }
        
        return $newBadges;
    }
    
    /**
     * Check and handle level up.
     *
     * @param int $userId
     * @param int $totalScore
     * @return int
     */
    private function checkLevelUp($userId, $totalScore)
    {
        $oldLevel = $this->getLevel($totalScore - 100); // Level sebelum penambahan
        $newLevel = $this->getLevel($totalScore);
        
        if ($newLevel > $oldLevel) {
            // Log level up
            Log::info("User {$userId} leveled up to level {$newLevel}");
            
            // Bisa ditambahkan notifikasi atau event level up di sini
            // event(new LevelUpEvent($userId, $newLevel));
            
            return $newLevel;
        }
        
        return $oldLevel;
    }
    
    /**
     * Get level based on total score.
     * Level 1: 0-99 points
     * Level 2: 100-199 points
     * Level 3: 200-299 points
     *
     * @param int $totalScore
     * @return int
     */
    private function getLevel($totalScore)
    {
        return floor($totalScore / 100) + 1;
    }
    
    /**
     * Get user's quiz statistics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserStats()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $userScore = UserScore::where('user_id', Auth::id())->first();
        $totalScore = $userScore ? $userScore->total_score : 0;
        $level = $this->getLevel($totalScore);
        $nextLevelPoints = $level * 100;
        $pointsNeeded = $nextLevelPoints - $totalScore;
        $progress = ($totalScore / $nextLevelPoints) * 100;
        
        $badges = UserBadge::where('user_id', Auth::id())
                           ->with('badge')
                           ->get();
        
        return response()->json([
            'total_score' => $totalScore,
            'level' => $level,
            'next_level_points' => $nextLevelPoints,
            'points_needed' => $pointsNeeded,
            'progress' => min(100, $progress),
            'badges_count' => $badges->count(),
            'badges' => $badges
        ]);
    }
}