<?php

use App\Http\Controllers\FCMController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // yes:

    Route::get('/push', [FCMController::class, 'index']);
    Route::post('/save-fcm-token', [FCMController::class, 'saveToken'])
        ->name('save.fcm.token');
    Route::post('/send-push', [FCMController::class, 'send'])
        ->name('send.push');
});

require __DIR__ . '/auth.php';
