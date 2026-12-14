<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LabPageController extends Controller
{
    private function entries(): array
    {
        return [
            1 => ['id' => 1, 'title' => 'First journal entry'],
            2 => ['id' => 2, 'title' => 'Learning named routes'],
        ];
    }

    public function index(): View
    {
        return view('lab.index', ['posts' => array_values($this->entries())]);
    }

    public function show(int $id): View
    {
        $posts = $this->entries();
        abort_unless(isset($posts[$id]), 404);

        return view('lab.show', ['post' => $posts[$id]]);
    }
}
