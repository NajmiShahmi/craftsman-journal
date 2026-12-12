<?php
namespace App\Http\Controllers;

use App\Models\GameQuestion;
use Illuminate\Http\Request;

class GameQuestionController extends Controller
{
    public function index()
    {
        $questions = GameQuestion::latest()->get();

        return view('games.admin.questions.index', compact('questions'));
    }

    public function create()
    {
        return view('games.admin.questions.create');
    }

    public function edit($id)
    {
        $question = GameQuestion::findOrFail($id);

        return view('games.admin.questions.edit', compact('question'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:255',
            'option_one' => 'required|string|max:255',
            'option_two' => 'required|string|max:255',
            'image_one' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_two' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'correct_answer' => 'required|string|in:' .
                $request->input('option_one') . ',' .
                $request->input('option_two'),
        ]);

        $validated['image_one'] = $request->file('image_one')->store('games', 'public');
        $validated['image_two'] = $request->file('image_two')->store('games', 'public');

        GameQuestion::create($validated);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Game question added successfully!');
    }

    public function update(Request $request, $id)
    {
        $question = GameQuestion::findOrFail($id);

        $validated = $request->validate([
            'question_text' => 'required|string|max:255',
            'option_one' => 'required|string|max:255',
            'option_two' => 'required|string|max:255',
            'image_one' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_two' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'correct_answer' => 'required|string|in:' .
                $request->input('option_one') . ',' .
                $request->input('option_two'),
        ]);

        if ($request->hasFile('image_one')) {
            $validated['image_one'] = $request->file('image_one')->store('games', 'public');
        } else {
            unset($validated['image_one']);
        }

        if ($request->hasFile('image_two')) {
            $validated['image_two'] = $request->file('image_two')->store('games', 'public');
        } else {
            unset($validated['image_two']);
        }

        $question->update($validated);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Game question updated successfully!');
    }

    public function destroy($id)
    {
        $question = GameQuestion::findOrFail($id);

        $question->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Game question deleted successfully!');
    }
}
