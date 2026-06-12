<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserScore;
use App\Models\Badge;
use App\Models\UserBadge;

class PuzzleController extends Controller
{
    /**
     * Display puzzle game dengan gambar RANDOM dari 18 gambar berbeda.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // ========================================
        // PUZZLE DENGAN 18 GAMBAR BERBEDA (RANDOM)
        // ========================================
        
        // Daftar semua gambar yang tersedia (18 gambar berbeda)
        $images = [
            'paru.png',        // Gambar 1: Paru-paru
            'nafas.png',       // Gambar 2: Sistem pernapasan
            'food.png',        // Gambar 3: Makanan sehat
            'masker.png',      // Gambar 4: Masker
            'olahraga.png',    // Gambar 5: Olahraga
            'rokok.png',       // Gambar 6: Bahaya rokok
            'pulmo.png',       // Gambar 7: Dr. Faeza Pulmo
            'edukasi.png',     // Gambar 8: Edukasi
            'mini-game.png',   // Gambar 9: Mini game
            'quiz.png',        // Gambar 10: Quiz
            'reward.png',      // Gambar 11: Reward
            'about.png',       // Gambar 12: Tentang
            'leaderboard.png', // Gambar 13: Leaderboard
            'ortu.png',        // Gambar 14: Orang tua
            'tebak.png',       // Gambar 15: Tebak gejala
            'drop.png',        // Gambar 16: Drag & drop
            'lawan.png',       // Gambar 17: Lawan virus
            'puzzle.png'       // Gambar 18: Puzzle
        ];
        
        // Pilih gambar secara RANDOM dari 18 gambar
        $randomImage = $images[array_rand($images)];
        
        // Kirim gambar random ke view puzzle
        return view('games.puzzle', compact('randomImage'));
    }
    
    /**
     * Save puzzle game score to database.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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
                $userScore->save();
                
                // Cek dan berikan badge berdasarkan skor
                $newBadges = $this->checkAndAwardBadges(Auth::id(), $userScore->total_score);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Skor puzzle berhasil disimpan +' . $score . ' poin',
                    'total_score' => $userScore->total_score,
                    'new_badges' => $newBadges
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu untuk menyimpan skor'
            ], 401);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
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
        
        // Get all badges ordered by required score
        $badges = Badge::orderBy('required_score', 'asc')->get();
        
        if ($badges->isEmpty()) {
            // Fallback badges jika tabel badge kosong
            $badges = collect([
                (object)['id' => 1, 'name' => 'Hero Oksigen', 'required_score' => 30, 'description' => 'Berhasil mengumpulkan 30 poin pertama'],
                (object)['id' => 2, 'name' => 'Penjaga Paru', 'required_score' => 100, 'description' => 'Telah mengumpulkan 100 poin'],
                (object)['id' => 3, 'name' => 'Dokter Kecil', 'required_score' => 250, 'description' => 'Menguasai pengetahuan tentang paru-paru'],
                (object)['id' => 4, 'name' => 'Pahlawan Udara', 'required_score' => 500, 'description' => 'Menjadi pahlawan sejati paru-paru'],
                (object)['id' => 5, 'name' => 'Master Paru-Paru', 'required_score' => 1000, 'description' => 'Master dalam menjaga kesehatan paru-paru'],
            ]);
        }
        
        foreach ($badges as $badge) {
            // Check if user already has this badge
            $hasBadge = UserBadge::where('user_id', $userId)
                                 ->where('badge_id', $badge->id)
                                 ->exists();
            
            // Award badge if not owned and score requirement met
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
     * Get random image for puzzle game (API endpoint).
     * Bisa digunakan untuk refresh gambar tanpa reload halaman.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRandomImage()
    {
        $images = [
            'paru.png', 'nafas.png', 'food.png', 'masker.png',
            'olahraga.png', 'rokok.png', 'pulmo.png', 'edukasi.png',
            'mini-game.png', 'quiz.png', 'reward.png', 'about.png',
            'leaderboard.png', 'ortu.png', 'tebak.png', 'drop.png',
            'lawan.png', 'puzzle.png'
        ];
        
        $randomImage = $images[array_rand($images)];
        
        return response()->json([
            'success' => true,
            'image' => $randomImage,
            'url' => asset('images/' . $randomImage)
        ]);
    }
}