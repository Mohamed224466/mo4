<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveStatus extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'current_question_id', 'is_accepting_answers', 'show_results'
    ];
}