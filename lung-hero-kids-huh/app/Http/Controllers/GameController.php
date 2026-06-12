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
     * Display symptom game dengan 7 soal RANDOM.
     *
     * @return \Illuminate\View\View
     */
    public function symptomGame()
    {
        // ========================================
        // UPDATE: Ambil 7 soal secara RANDOM dari database
        // ========================================
        $symptoms = SymptomGame::inRandomOrder()->take(7)->get();
        
        // Jika tidak ada data di database, berikan data default (7 soal)
        if($symptoms->isEmpty()) {
            $symptoms = collect([
                (object)[
                    'id' => 1, 
                    'symptom_name' => 'Batuk terus-menerus', 
                    'description' => 'Batuk yang tidak kunjung sembuh lebih dari 3 hari', 
                    'is_correct' => true, 
                    'fun_fact' => '✅ Batuk adalah cara tubuh mengeluarkan lendir dari paru-paru! +10 poin', 
                    'points' => 10
                ],
                (object)[
                    'id' => 2, 
                    'symptom_name' => 'Sesak napas', 
                    'description' => 'Merasa napas pendek dan sulit bernapas', 
                    'is_correct' => true, 
                    'fun_fact' => '✅ Paru-paru yang sehat bisa menampung 5 liter udara! +10 poin', 
                    'points' => 10
                ],
                (object)[
                    'id' => 3, 
                    'symptom_name' => 'Demam tinggi', 
                    'description' => 'Suhu badan di atas 38°C', 
                    'is_correct' => true, 
                    'fun_fact' => '✅ Demam adalah cara tubuh melawan infeksi! +10 poin', 
                    'points' => 10
                ],
                (object)[
                    'id' => 4, 
                    'symptom_name' => 'Pilek', 
                    'description' => 'Hidung berair dan bersin-bersin', 
                    'is_correct' => true, 
                    'fun_fact' => '✅ Pilek bisa menjadi gejala awal infeksi saluran napas +10 poin', 
                    'points' => 10
                ],
                (object)[
                    'id' => 5, 
                    'symptom_name' => 'Sakit perut', 
                    'description' => 'Perut terasa nyeri dan mual', 
                    'is_correct' => false, 
                    'fun_fact' => '❌ Sakit perut biasanya berhubungan dengan pencernaan, bukan paru-paru', 
                    'points' => 0
                ],
                (object)[
                    'id' => 6, 
                    'symptom_name' => 'Sakit kepala', 
                    'description' => 'Kepala terasa pusing dan berdenyut', 
                    'is_correct' => false, 
                    'fun_fact' => '❌ Sakit kepala bisa karena banyak hal, tidak selalu penyakit paru-paru', 
                    'points' => 0
                ],
                (object)[
                    'id' => 7, 
                    'symptom_name' => 'Mata gatal', 
                    'description' => 'Rasa gatal pada mata', 
                    'is_correct' => false, 
                    'fun_fact' => '❌ Mata gatal biasanya karena alergi, bukan penyakit paru-paru', 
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
        $request->validate([
            'symptom_id' => 'required|exists:symptom_games,id',
            'user_answer' => 'required|boolean'
        ]);
        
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
            'points' => $isCorrect ? $symptom->points : 0,
            'fun_fact' => $symptom->fun_fact
        ]);
    }
    
    /**
     * Display drag and drop game dengan 7 item RANDOM.
     *
     * @return \Illuminate\View\View
     */
    public function dragDropGame()
    {
        // Daftar semua item yang tersedia
        $allItems = [
            // Healthy items
            ['name' => 'Memakai Masker', 'type' => 'healthy', 'icon' => '😷', 'description' => 'Melindungi dari virus dan polusi'],
            ['name' => 'Makan Buah Apel', 'type' => 'healthy', 'icon' => '🍎', 'description' => 'Buah-buahan baik untuk paru-paru'],
            ['name' => 'Minum Air Putih', 'type' => 'healthy', 'icon' => '💧', 'description' => 'Menjaga kelembaban saluran napas'],
            ['name' => 'Olahraga Pagi', 'type' => 'healthy', 'icon' => '🏃', 'description' => 'Meningkatkan kapasitas paru-paru'],
            ['name' => 'Makan Makanan Bergizi', 'type' => 'healthy', 'icon' => '🥗', 'description' => 'Meningkatkan sistem imun'],
            ['name' => 'Istirahat Cukup', 'type' => 'healthy', 'icon' => '😴', 'description' => 'Memulihkan energi tubuh'],
            ['name' => 'Jauhi Debu', 'type' => 'healthy', 'icon' => '🧹', 'description' => 'Debu bisa mengganggu pernapasan'],
            ['name' => 'Tanaman Hias', 'type' => 'healthy', 'icon' => '🌿', 'description' => 'Tanaman membantu membersihkan udara'],
            ['name' => 'Cuci Tangan', 'type' => 'healthy', 'icon' => '🧼', 'description' => 'Mencegah masuknya kuman'],
            ['name' => 'Ventilasi Baik', 'type' => 'healthy', 'icon' => '🪟', 'description' => 'Sirkulasi udara lancar'],
            
            // Unhealthy items
            ['name' => 'Menghirup Asap Rokok', 'type' => 'unhealthy', 'icon' => '🚬', 'description' => 'Merusak jaringan paru-paru'],
            ['name' => 'Polusi Udara', 'type' => 'unhealthy', 'icon' => '🏭', 'description' => 'Menyebabkan iritasi paru-paru'],
            ['name' => 'Rokok Elektrik', 'type' => 'unhealthy', 'icon' => '💨', 'description' => 'Tetap berbahaya untuk paru-paru'],
            ['name' => 'Ventilasi Buruk', 'type' => 'unhealthy', 'icon' => '🏠', 'description' => 'Sirkulasi udara yang buruk berbahaya'],
            ['name' => 'Debu Beracun', 'type' => 'unhealthy', 'icon' => '☠️', 'description' => 'Dapat menyebabkan iritasi paru-paru'],
            ['name' => 'Bahan Kimia', 'type' => 'unhealthy', 'icon' => '🧪', 'description' => 'Berbahaya jika terhirup'],
            ['name' => 'Asap Kendaraan', 'type' => 'unhealthy', 'icon' => '🚗', 'description' => 'Mengandung zat berbahaya'],
            ['name' => 'Lingkungan Kotor', 'type' => 'unhealthy', 'icon' => '🗑️', 'description' => 'Sumber penyakit'],
        ];
        
        // ========================================
        // UPDATE: Ambil 7 item secara RANDOM (acak)
        // ========================================
        $healthyItems = collect($allItems)->shuffle()->take(7)->toArray();
        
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
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Harap login terlebih dahulu untuk menyimpan skor'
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
            
            $userScore->total_score += $score;
            $userScore->save();
            
            $newBadgesAwarded = $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
            
            return response()->json([
                'success' => true, 
                'score' => $score,
                'total_score' => $userScore->total_score,
                'new_badges' => $newBadgesAwarded
            ]);
            
        } catch (\Exception $e) {
            Log::error('Save drag drop score error: ' . $e->getMessage());
            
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
     * @return array List of newly awarded badges
     */
    private function checkAndAwardBadges($userId, $totalScore)
    {
        $newBadges = [];
        
        $badges = Badge::orderBy('required_score', 'asc')->get();
        
        if ($badges->isEmpty()) {
            $badges = collect([
                (object)['id' => 1, 'name' => 'Hero Oksigen', 'required_score' => 30, 'description' => 'Berhasil mengumpulkan 30 poin pertama!'],
                (object)['id' => 2, 'name' => 'Penjaga Paru', 'required_score' => 100, 'description' => 'Telah mengumpulkan 100 poin!'],
                (object)['id' => 3, 'name' => 'Dokter Kecil', 'required_score' => 250, 'description' => 'Menguasai pengetahuan tentang paru-paru!'],
                (object)['id' => 4, 'name' => 'Pahlawan Udara', 'required_score' => 500, 'description' => 'Menjadi pahlawan sejati paru-paru!'],
                (object)['id' => 5, 'name' => 'Master Paru-Paru', 'required_score' => 1000, 'description' => 'Master dalam menjaga kesehatan paru-paru!'],
            ]);
        }
        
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
     * Get user's game statistics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserStats()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $userScore = UserScore::where('user_id', Auth::id())->first();
        $badges = UserBadge::where('user_id', Auth::id())
                           ->with('badge')
                           ->get();
        
        return response()->json([
            'total_score' => $userScore ? $userScore->total_score : 0,
            'badges' => $badges,
            'badges_count' => $badges->count()
        ]);
    }
    
    /**
     * Save puzzle game score.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function savePuzzleScore(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Harap login terlebih dahulu'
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
            
            $userScore->total_score += $score;
            $userScore->save();
            
            $newBadgesAwarded = $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
            
            return response()->json([
                'success' => true,
                'score' => $score,
                'total_score' => $userScore->total_score,
                'new_badges' => $newBadgesAwarded
            ]);
            
        } catch (\Exception $e) {
            Log::error('Save puzzle score error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan skor'
            ], 500);
        }
    }
}