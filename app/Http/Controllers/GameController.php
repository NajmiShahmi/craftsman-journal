<?php

namespace App\Http\Controllers;

use App\Models\GameQuestion;
use App\Models\GameResult;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // Display game instruction page
    public function instruction()
    {
        return view('games.instruction');
    }

    // Start game with 3 random questions
    public function play()
    {
        $questions = GameQuestion::inRandomOrder()
            ->take(3)
            ->get();

        if ($questions->count() < 3) {
            return redirect()
                ->route('game.instruction')
                ->with('error', 'Please add at least 3 game questions first.');
        }

        return view('games.play', compact('questions'));
    }

    // Save game result
    public function result(Request $request)
    {
        $validated = $request->validate([
            'correct_answers' => 'required|integer|min:0|max:3',
        ]);

        $correctAnswers = $validated['correct_answers'];

        $messages = [
            0 => 'Try Again!',
            1 => 'Nice Try!',
            2 => 'Good Job!',
            3 => 'Excellent!',
        ];

        $result = GameResult::create([
            'total_questions' => 3,
            'correct_answers' => $correctAnswers,
            'total_stars' => $correctAnswers,
            'result_message' => $messages[$correctAnswers],
        ]);

        return view('games.result', compact('result'));
    }
}
