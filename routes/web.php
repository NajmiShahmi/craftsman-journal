<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameQuestionController;
use App\Http\Controllers\LabFormController;
use App\Http\Controllers\LabNoteController;
use App\Http\Controllers\LabPageController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// AESSS Games Module
Route::get('/game', [GameController::class, 'instruction'])->name('game.instruction');

Route::get('/game/play', [GameController::class, 'play'])->name('game.play');

Route::post('/game/result', [GameController::class, 'result'])->name('game.result');

// Admin Game Question CRUD
Route::prefix('admin/questions')->name('admin.questions.')->group(function () {
    Route::get('/', [GameQuestionController::class, 'index'])->name('index');
    Route::get('/create', [GameQuestionController::class, 'create'])->name('create');
    Route::post('/', [GameQuestionController::class, 'store'])->name('store');

    // Edit and Update
    Route::get('/{id}/edit', [GameQuestionController::class, 'edit'])->name('edit');
    Route::put('/{id}', [GameQuestionController::class, 'update'])->name('update');

    // Delete
    Route::delete('/{id}', [GameQuestionController::class, 'destroy'])->name('destroy');
});

Route::redirect('/', '/posts');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:login')->name('auth.authenticate');
    Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('auth.store');
    Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'emailResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'updatePassword'])->middleware('throttle:5,1')->name('password.update');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('/email/verify', fn () => view('auth.verify'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return to_route('posts.index')->with('status', 'Your email address is verified.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link sent.');
    })->middleware('throttle:6,1')->name('verification.send');
    Route::get('/posts/{post}/attachment', [PostController::class, 'attachment'])->name('posts.attachment');
    Route::resource('posts', PostController::class)->except(['index', 'show']);
});
Route::resource('posts', PostController::class)->only(['index', 'show']);
Route::get('/lab/hello/{name?}', function (string $name = 'Artisan') {
    return response()->json(['message' => "Hello, {$name}!"]);
})->where('name', '[A-Za-z]+')->name('lab.hello'); // ............lesson 1
Route::get('/lab/posts', [LabPageController::class, 'index'])
    ->name('lab.posts.index');

Route::get('/lab/posts/{id}', [LabPageController::class, 'show'])
    ->whereNumber('id')
    ->name('lab.posts.show');
Route::get('/lab/forms', [LabFormController::class, 'create'])
    ->name('lab.forms.create');

Route::post('/lab/forms', [LabFormController::class, 'store'])
    ->name('lab.forms.store');
Route::get('/lab/database', function () {
    return response()->json([
        'connection' => config('database.default'),
        'users' => User::count(),
        'posts' => Post::count(),
        'summary_column' => Schema::hasColumn('posts', 'summary'),
    ]);
})->name('lab.database');
Route::resource('lab/notes', LabNoteController::class)->names('lab.notes');
