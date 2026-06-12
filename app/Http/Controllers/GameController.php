<?php

namespace App\Http\Controllers;

use App\Models\SymptomGame;
use App\Models\UserScore;
use App\Models\Badge;
use App\Models\UserBadge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GameController extends Controller
{
    /**
     * Display games index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('games.index');
    }
    
    /**
     * Display symptom game dengan soal dari database.
     *
     * @return \Illuminate\View\View
     */
    public function symptomGame()
    {
        $symptoms = SymptomGame::all();
        
        // Jika tidak ada data di database, berikan data default
        if($symptoms->isEmpty()) {
            $symptoms = collect([
                (object)[
                    'id' => 1, 
                    'symptom_name' => 'Batuk', 
                    'description' => 'Batuk terus-menerus', 
                    'is_correct' => true, 
                    'fun_fact' => 'Batuk adalah cara tubuh membersihkan paru-paru', 
                    'points' => 10
                ],
                (object)[
                    'id' => 2, 
                    'symptom_name' => 'Sesak Napas', 
                    'description' => 'Sulit bernapas', 
                    'is_correct' => true, 
                    'fun_fact' => 'Sesak napas perlu segera diperiksakan', 
                    'points' => 10
                ],
                (object)[
                    'id' => 3, 
                    'symptom_name' => 'Demam', 
                    'description' => 'Suhu badan tinggi', 
                    'is_correct' => true, 
                    'fun_fact' => 'Demam tanda tubuh melawan infeksi', 
                    'points' => 10
                ],
                (object)[
                    'id' => 4, 
                    'symptom_name' => 'Sakit Perut', 
                    'description' => 'Perut terasa nyeri', 
                    'is_correct' => false, 
                    'fun_fact' => 'Sakit perut biasanya bukan gejala paru-paru', 
                    'points' => 0
                ],
            ]);
        }
        
        return view('games.symptom-game', compact('symptoms'));
    }
    
    /**
     * Check symptom answer.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkSymptom(Request $request)
    {
        $symptom = SymptomGame::find($request->symptom_id);
        $isCorrect = ($symptom->is_correct == $request->user_answer);
        
        if (Auth::check() && $isCorrect) {
            $userScore = UserScore::firstOrCreate(
                ['user_id' => Auth::id()],
                ['total_score' => 0, 'quiz_completed' => 0]
            );
            $userScore->total_score += $symptom->points;
            $userScore->save();
            
            $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
        }
        
        return response()->json([
            'correct' => $isCorrect,
            'message' => $isCorrect ? '✅ Benar! ' . $symptom->fun_fact : '❌ Salah! ' . $symptom->fun_fact,
            'points' => $isCorrect ? $symptom->points : 0
        ]);
    }
    
    /**
     * Display drag and drop game.
     *
     * @return \Illuminate\View\View
     */
    public function dragDropGame()
    {
        $healthyItems = [
            ['name' => 'Memakai Masker', 'type' => 'healthy', 'icon' => '😷', 'description' => 'Melindungi dari virus dan polusi'],
            ['name' => 'Makan Buah Apel', 'type' => 'healthy', 'icon' => '🍎', 'description' => 'Buah-buahan baik untuk paru-paru'],
            ['name' => 'Minum Air Putih', 'type' => 'healthy', 'icon' => '💧', 'description' => 'Menjaga kelembaban saluran napas'],
            ['name' => 'Olahraga Pagi', 'type' => 'healthy', 'icon' => '🏃', 'description' => 'Meningkatkan kapasitas paru-paru'],
            ['name' => 'Menghirup Asap Rokok', 'type' => 'unhealthy', 'icon' => '🚬', 'description' => 'Merusak jaringan paru-paru'],
            ['name' => 'Polusi Udara', 'type' => 'unhealthy', 'icon' => '🏭', 'description' => 'Menyebabkan iritasi paru-paru'],
            ['name' => 'Makan Makanan Bergizi', 'type' => 'healthy', 'icon' => '🥗', 'description' => 'Meningkatkan sistem imun'],
            ['name' => 'Istirahat Cukup', 'type' => 'healthy', 'icon' => '😴', 'description' => 'Memulihkan energi tubuh'],
        ];
        
        return view('games.drag-drop', compact('healthyItems'));
    }
    
    /**
     * Display fight virus game.
     *
     * @return \Illuminate\View\View
     */
    public function fightVirus()
    {
        return view('games.fight-virus');
    }
    
    /**
     * Save drag and drop game score.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveDragDropScore(Request $request)
    {
        $score = $request->score;
        
        if (Auth::check()) {
            $userScore = UserScore::firstOrCreate(
                ['user_id' => Auth::id()],
                ['total_score' => 0, 'quiz_completed' => 0]
            );
            $userScore->total_score += $score;
            $userScore->save();
            
            $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
        }
        
        return response()->json(['success' => true, 'score' => $score]);
    }
    
    /**
     * Check and award badges based on user's total score.
     *
     * @param int $userId
     * @param int $totalScore
     * @return void
     */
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
                    'badge_id' => $badge->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
    }
}