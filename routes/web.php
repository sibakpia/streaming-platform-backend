<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MateriController;

Route::get('/', function () {
    return redirect('/login');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Materi routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MateriController::class, 'dashboard'])->name('dashboard');
    Route::get('/materi/{id}', [MateriController::class, 'showMateri'])->name('materi');
    Route::get('/materi/{materi_id}/chapter/{chapter_id}', [MateriController::class, 'showChapter'])->name('chapter');
});

require __DIR__.'/auth.php';
