<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\ProfileController;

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
    Route::get('/dashboard', [SmsController::class, 'dashboard'])->name('dashboard');
    Route::post('/upload-recipients', [SmsController::class, 'uploadRecipients'])->name('upload.recipients');
    Route::post('/send-sms', [SmsController::class, 'sendSms'])->name('send.sms');
});




require __DIR__.'/auth.php';
