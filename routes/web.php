<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    Route::middleware(['auth'])->group(function () {
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
});
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

Route::middleware(['auth'])->group(function () {
    // Rute untuk halaman form (ini yang error tadi)
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    
    // Rute untuk menyimpan data laporan
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    
    // Rute untuk melihat daftar laporan
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
});

Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

require __DIR__.'/auth.php';
