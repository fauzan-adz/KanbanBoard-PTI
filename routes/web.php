<?php

use App\Http\Controllers\BoardListController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupMemberController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', fn () => redirect()->route('groups.index'));
Route::get('/home', fn () => redirect()->route('groups.index'))->name('home');

Route::middleware('auth')->group(function () {
    // Group Dashboard & CRUD
    Route::resource('groups', GroupController::class)->except(['create', 'edit']);

    Route::prefix('groups/{group}')->name('groups.')->group(function () {
        // Group Members (Invite via username, update role, remove)
        Route::post('/members', [GroupMemberController::class, 'store'])->name('members.store');
        Route::patch('/members/{user}', [GroupMemberController::class, 'update'])->name('members.update');
        Route::delete('/members/{user}', [GroupMemberController::class, 'destroy'])->name('members.destroy');

        // Categories CRUD
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Board Lists CRUD
        Route::post('/lists', [BoardListController::class, 'store'])->name('lists.store');
        Route::patch('/lists/{boardList}', [BoardListController::class, 'update'])->name('lists.update');
        Route::delete('/lists/{boardList}', [BoardListController::class, 'destroy'])->name('lists.destroy');

        // Cards: Direct Create, Request Card, Approval, Detail Log, Delete, AJAX Move
        Route::post('/cards', [CardController::class, 'store'])->name('cards.store');
        Route::post('/cards/request', [CardController::class, 'requestCard'])->name('cards.request');
        Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');
        Route::post('/cards/{card}/approve', [CardController::class, 'approve'])->name('cards.approve');
        Route::post('/cards/{card}/reject', [CardController::class, 'reject'])->name('cards.reject');
        Route::patch('/cards/{card}/move', [CardController::class, 'move'])->name('cards.move');
        Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');
    });
});
