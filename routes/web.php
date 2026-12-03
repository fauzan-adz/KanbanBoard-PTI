<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BoardListController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupMemberController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/groups');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
|
| Only the flows the application actually uses are registered: login,
| registration, logout, and password reset. Email verification and password
| confirmation are intentionally omitted because User does not implement
| MustVerifyEmail.
|
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Groups
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::resource('groups', GroupController::class)->except(['create', 'edit']);

    Route::prefix('groups/{group}')->name('groups.')->scopeBindings()->group(function () {
        // Group members (invite by username, change role, remove)
        Route::post('/members', [GroupMemberController::class, 'store'])->name('members.store');
        Route::patch('/members/{user}', [GroupMemberController::class, 'update'])->name('members.update');
        Route::delete('/members/{user}', [GroupMemberController::class, 'destroy'])->name('members.destroy');

        // Categories
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Board lists
        Route::post('/lists', [BoardListController::class, 'store'])->name('lists.store');
        Route::patch('/lists/{boardList}', [BoardListController::class, 'update'])->name('lists.update');
        Route::delete('/lists/{boardList}', [BoardListController::class, 'destroy'])->name('lists.destroy');

        // Cards
        Route::post('/cards', [CardController::class, 'store'])->name('cards.store');
        Route::post('/cards/request', [CardController::class, 'requestCard'])->name('cards.request');
        Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');
        Route::post('/cards/{card}/approve', [CardController::class, 'approve'])->name('cards.approve');
        Route::post('/cards/{card}/reject', [CardController::class, 'reject'])->name('cards.reject');
        Route::patch('/cards/{card}/move', [CardController::class, 'move'])->name('cards.move');
        Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');
    });
});
