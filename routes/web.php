<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;


Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('notes', NoteController::class);
});

Route::get('/', function () {
    return view('welcome');
});
// Route bawaan Breeze kita arahkan ke NoteController@index
Route::get('/dashboard', [NoteController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
