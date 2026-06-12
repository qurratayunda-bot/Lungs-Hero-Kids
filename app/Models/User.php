<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nis',
        'name',
        'student_name',
        'email',
        'age',
        'gender',
        'is_admin',
        'password',
    ];
    
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
        'age' => 'integer',
    ];
    
    /**
     * Get the user's gender label.
     *
     * @return string
     */
    public function getGenderLabelAttribute()
    {
        return $this->gender == 'Laki-laki' ? '👦 Laki-laki' : '👧 Perempuan';
    }
    
    /**
     * Get the display name for the user.
     *
     * @return string
     */
    public function getDisplayNameAttribute()
    {
        return $this->student_name ?? $this->name;
    }
    
    /**
     * Scope a query to only include users of a given age range.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $minAge
     * @param int $maxAge
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAgeBetween($query, $minAge, $maxAge)
    {
        return $query->whereBetween('age', [$minAge, $maxAge]);
    }
    
    /**
     * Check if user is an admin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->is_admin === true;
    }
    
    /**
     * Get the user's score.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function score()
    {
        return $this->hasOne(UserScore::class);
    }
    
    /**
     * Get the user's badges.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
                    ->withPivot('earned_at')
                    ->withTimestamps();
    }
    
    /**
     * Get the user's quiz scores.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function quizScores()
    {
        return $this->hasMany(QuizScore::class);
    }
    
    /**
     * Get the user's game scores.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function gameScores()
    {
        return $this->hasMany(GameScore::class);
    }
    
    /**
     * Get the total score from all activities.
     *
     * @return int
     */
    public function getTotalScoreAttribute()
    {
        $quizTotal = $this->quizScores()->sum('score');
        $gameTotal = $this->gameScores()->sum('score');
        return $quizTotal + $gameTotal;
    }
    
    /**
     * Find user for login using NIS or email.
     *
     * @param string $username
     * @return \App\Models\User|null
     */
    public function findForPassport($username)
    {
        return $this->where('nis', $username)->orWhere('email', $username)->first();
    }
}