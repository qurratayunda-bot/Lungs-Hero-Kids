<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SymptomGame extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'symptom_name',
        'description',
        'is_correct',
        'fun_fact',
        'points'
    ];
}