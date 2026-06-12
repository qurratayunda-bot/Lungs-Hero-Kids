<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserScore extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_scores';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'total_score',
        'quiz_completed'
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_score' => 'integer',
        'quiz_completed' => 'integer',
    ];
    
    /**
     * Get the user that owns the score.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the current level based on total score.
     * Level 1: 0-99 points
     * Level 2: 100-199 points
     * Level 3: 200-299 points
     * And so on...
     *
     * @return int
     */
    public function getLevel()
    {
        return floor($this->total_score / 100) + 1;
    }
    
    /**
     * Get the score needed to reach the next level.
     *
     * @return int
     */
    public function getNextLevelScore()
    {
        $currentLevel = $this->getLevel();
        return $currentLevel * 100;
    }
    
    /**
     * Get the progress percentage to the next level.
     *
     * @return float
     */
    public function getProgressToNextLevel()
    {
        $currentLevel = $this->getLevel();
        $currentLevelScore = ($currentLevel - 1) * 100;
        $scoreInLevel = $this->total_score - $currentLevelScore;
        return min(100, ($scoreInLevel / 100) * 100);
    }
    
    /**
     * Get the remaining points needed to reach the next level.
     *
     * @return int
     */
    public function getPointsToNextLevel()
    {
        $nextLevelScore = $this->getNextLevelScore();
        return max(0, $nextLevelScore - $this->total_score);
    }
    
    /**
     * Get the level badge/image based on current level.
     *
     * @return string
     */
    public function getLevelBadge()
    {
        $level = $this->getLevel();
        
        if ($level <= 2) {
            return '🥉'; // Bronze
        } elseif ($level <= 5) {
            return '🥈'; // Silver
        } elseif ($level <= 8) {
            return '🥇'; // Gold
        } else {
            return '💎'; // Diamond
        }
    }
    
    /**
     * Get the level title based on current level.
     *
     * @return string
     */
    public function getLevelTitle()
    {
        $level = $this->getLevel();
        
        if ($level <= 2) {
            return 'Pemula';
        } elseif ($level <= 5) {
            return 'Pejuang';
        } elseif ($level <= 8) {
            return 'Pahlawan';
        } else {
            return 'Legenda';
        }
    }
    
    /**
     * Add points to total score.
     *
     * @param int $points
     * @return $this
     */
    public function addPoints($points)
    {
        $this->total_score += $points;
        $this->save();
        
        return $this;
    }
    
    /**
     * Increment quiz completed count.
     *
     * @return $this
     */
    public function incrementQuizCompleted()
    {
        $this->quiz_completed++;
        $this->save();
        
        return $this;
    }
}