<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChildProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff\StaffChildController;
use App\Http\Controllers\Staff\StaffParentController;
use App\Http\Controllers\Staff\StaffRoleController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => Auth::check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.forgot');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:6,1')->name('password.update');
});

Route::middleware(['auth', 'auth.session', RoleMiddleware::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::middleware(RoleMiddleware::class . ':parent')->group(function () {
        Route::get('/children', [ChildProfileController::class, 'index'])->name('children.index');
        Route::get('/children/create', [ChildProfileController::class, 'create'])->name('children.create');
        Route::post('/children', [ChildProfileController::class, 'store'])->name('children.store');
        Route::get('/children/{child}', [ChildProfileController::class, 'show'])->name('children.show');
        Route::get('/children/{child}/edit', [ChildProfileController::class, 'edit'])->name('children.edit');
        Route::put('/children/{child}', [ChildProfileController::class, 'update'])->name('children.update');
        Route::delete('/children/{child}', [ChildProfileController::class, 'destroy'])->name('children.destroy');
    });

    Route::middleware(RoleMiddleware::class . ':staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/parents', [StaffParentController::class, 'index'])->name('parents.index');
        Route::get('/parents/create', [StaffParentController::class, 'create'])->name('parents.create');
        Route::post('/parents', [StaffParentController::class, 'store'])->name('parents.store');
        Route::get('/parents/{parent}', [StaffParentController::class, 'show'])->name('parents.show');
        Route::get('/parents/{parent}/edit', [StaffParentController::class, 'edit'])->name('parents.edit');
        Route::put('/parents/{parent}', [StaffParentController::class, 'update'])->name('parents.update');
        Route::delete('/parents/{parent}', [StaffParentController::class, 'destroy'])->name('parents.destroy');
        Route::get('/children', [StaffChildController::class, 'index'])->name('children.index');
        Route::get('/children/create', [StaffChildController::class, 'create'])->name('children.create');
        Route::post('/children', [StaffChildController::class, 'store'])->name('children.store');
        Route::get('/children/{child}', [StaffChildController::class, 'show'])->name('children.show');
        Route::get('/children/{child}/edit', [StaffChildController::class, 'edit'])->name('children.edit');
        Route::put('/children/{child}', [StaffChildController::class, 'update'])->name('children.update');
        Route::delete('/children/{child}', [StaffChildController::class, 'destroy'])->name('children.destroy');
        Route::get('/roles', [StaffRoleController::class, 'index'])->name('roles.index');
        Route::post('/roles/{user}/assign', [StaffRoleController::class, 'assignAdminRole'])->name('roles.assign');
        Route::get('/roles/{user}/remove', [StaffRoleController::class, 'confirmRemoval'])->name('roles.remove.confirm');
        Route::delete('/roles/{user}/remove', [StaffRoleController::class, 'removeAdminRole'])->name('roles.remove');
    });
});
