<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('users', \App\Http\Controllers\UserController::class)->except(['show']);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('items', \App\Http\Controllers\ItemController::class);
    Route::resource('stocks', \App\Http\Controllers\StockController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/reports/stock', [\App\Http\Controllers\ReportController::class, 'stock'])->name('reports.stock');
});

require __DIR__.'/auth.php';
