<?php

use App\Auth\Adapter\AuthController;
use App\Conversation\Adapter\ConversationController;
use App\Message\Adapter\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::post('/conversations', [ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/conversations/search', [ConversationController::class, 'search'])->name('conversations.search');
    Route::get('/conversations/{id}', [ConversationController::class, 'show'])->name('conversations.show');

    Route::get('/conversations/{conversationId}/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/conversations/{conversationId}/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::put('/conversations/{conversationId}/messages/{id}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('/conversations/{conversationId}/messages/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');
});
