<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Badge extends Model
{
    protected $fillable = [
        'name',
        'image',
        'description',
        'required_score'
    ];
    
    protected $casts = [
        'required_score' => 'integer'
    ];
    
    public function userBadges(): HasMany
    {
        return $this->hasMany(UserBadge::class);
    }
}