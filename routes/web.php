<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Socialite routes
Route::get('/auth/redirect/{provider}', [AuthController::class, 'redirectToProvider'])->name('social.redirect');
Route::get('/auth/callback/{provider}', [AuthController::class, 'handleProviderCallback'])->name('social.callback');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// membership update (for testing/demo purposes)
Route::post('/membership', [AuthController::class, 'updateMembership'])->middleware('auth')->name('membership.update');

// Content routes
use App\Http\Controllers\ContentController;
Route::get('/content/{content}', [ContentController::class, 'show'])->middleware('auth')->name('content.show');
Route::get('/contents', [ContentController::class, 'index'])->middleware('auth')->name('contents.index');

// Admin routes
use App\Http\Controllers\Admin\ContentAdminController;
use App\Http\Controllers\Admin\UserAdminController;

Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('admin.home');

    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Contents
    Route::get('/contents', [ContentAdminController::class, 'index'])->name('admin.contents.index');
    Route::get('/contents/create', [ContentAdminController::class, 'create'])->name('admin.contents.create');
    Route::post('/contents', [ContentAdminController::class, 'store'])->name('admin.contents.store');
    Route::get('/contents/{content}/edit', [ContentAdminController::class, 'edit'])->name('admin.contents.edit');
    Route::put('/contents/{content}', [ContentAdminController::class, 'update'])->name('admin.contents.update');
    Route::delete('/contents/{content}', [ContentAdminController::class, 'destroy'])->name('admin.contents.destroy');

    // Users
    Route::get('/users', [UserAdminController::class, 'index'])->name('admin.users.index');
    Route::get('/users/{user}/edit', [UserAdminController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [UserAdminController::class, 'update'])->name('admin.users.update');
});
