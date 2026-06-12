<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\UserScore;
use App\Models\Badge;
use App\Models\UserBadge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::all();
        $userScore = null;
        
        if (Auth::check()) {
            $userScore = UserScore::where('user_id', Auth::id())->first();
        }
        
        return view('quiz.index', compact('quizzes', 'userScore'));
    }
    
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
        }
        
        return response()->json([
            'correct' => $isCorrect,
            'correct_answer' => $quiz->correct_answer,
            'explanation' => $isCorrect ? '🎉 Hebat! Jawabanmu benar! +' . $quiz->points . ' poin' : '😢 Yah, jawabanmu salah. Jawaban yang benar adalah ' . $quiz->correct_answer . '. Yuk belajar lagi!'
        ]);
    }
    
    // TAMBAHKAN METHOD INI (untuk save score dari quiz)
    public function saveScore(Request $request)
    {
        try {
            $score = $request->input('score', 0);
            
            if (Auth::check()) {
                $userScore = UserScore::firstOrCreate(
                    ['user_id' => Auth::id()],
                    ['total_score' => 0, 'quiz_completed' => 0]
                );
                $userScore->total_score += $score;
                $userScore->quiz_completed += 1;
                $userScore->save();
                
                // Cek badge
                $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Skor berhasil disimpan!',
                    'total_score' => $userScore->total_score
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ], 401);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function checkAndAwardBadges($userId, $totalScore)
    {
        $badges = Badge::all();
        
        foreach ($badges as $badge) {
            $hasBadge = UserBadge::where('user_id', $userId)
                                 ->where('badge_id', $badge->id)
                                 ->exists();
            
            if (!$hasBadge && $totalScore >= $badge->required_score) {
                UserBadge::create([
                    'user_id' => $userId,
                    'badge_id' => $badge->id
                ]);
            }
        }
    }
}