<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FruitsController;
use App\Http\Controllers\ReportsController;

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
    
    // Fruits routes
    Route::get('/fruits', [FruitsController::class, 'index'])->name('Fruits.index');
    Route::get('/fruits/create', [FruitsController::class, 'create'])->name('Fruits.create');
    Route::post('/fruits', [FruitsController::class, 'store'])->name('Fruits.store');
    Route::get('/fruits/{fruit}', [FruitsController::class, 'show'])->name('Fruits.show');
    Route::get('/fruits/{fruit}/edit', [FruitsController::class, 'edit'])->name('Fruits.edit');
    Route::patch('/fruits/{fruit}', [FruitsController::class, 'update'])->name('Fruits.update');
    Route::delete('/fruits/{fruit}', [FruitsController::class, 'destroy'])->name('Fruits.destroy');
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportsController::class, 'export'])->name('reports.export');
    
});


require __DIR__.'/auth.php';
