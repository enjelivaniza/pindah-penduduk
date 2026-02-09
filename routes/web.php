<?php

use App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PindahController;

Route::get('/', Controllers\HomeController::class)->name('home');

Route::get('/dashboard', Controllers\DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('pindahs', Controllers\PindahController::class);
    Route::get('pindahs/{id}/print', [Controllers\PindahController::class, 'print'])->name('pindahs.print');
    Route::get('/profile', [Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/pengajuan', [Controllers\AdminController::class, 'index'])->name('index');
        Route::get('/pengajuan/{id}', [Controllers\AdminController::class, 'show'])->name('show');
        Route::get('/pengajuan/{id}/download-kk', [Controllers\AdminController::class, 'downloadKK'])->name('download-kk');
        Route::post('/pengajuan/{id}/verify', [Controllers\AdminController::class, 'verify'])->name('verify');
        Route::post('/pengajuan/{id}/accept', [Controllers\AdminController::class, 'accept'])->name('accept');
        Route::post('/pengajuan/{id}/reject', [Controllers\AdminController::class, 'reject'])->name('reject');
    });
});



require __DIR__.'/auth.php';
