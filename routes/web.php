<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::view('/', 'chat')->name('chat.index');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
