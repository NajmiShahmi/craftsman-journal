<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameQuestion extends Model
{
    protected $fillable = [
        'question_text',
        'option_one',
        'option_two',
        'image_one',
        'image_two',
        'correct_answer',
        'correct_image',
    ];
}
