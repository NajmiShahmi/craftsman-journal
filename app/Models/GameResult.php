<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameResult extends Model
{
    protected $fillable = [
        'total_questions',
        'correct_answers',
        'total_stars',
        'result_message',
    ];
}
