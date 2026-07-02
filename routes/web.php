<?php

use App\Http\Controllers\ChatStreamController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
})->name('generate');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::get('/edit', function () {
        return view('edit');
    })->name('edit');

    Route::get('/history', function () {
        return view('history');
    })->name('history');

    Route::get('/code', function () {
        return view('code');
    })->name('code');

    Route::get('/files', function () {
        return view('files');
    })->name('files');

    Route::post('/api/chat/stream', [ChatStreamController::class, 'stream'])
        ->name('api.chat.stream')
        ->middleware('throttle:30,1');
});
