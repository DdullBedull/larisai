<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\LiveController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\RestockController;
use App\Http\Controllers\PricingController;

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
    Route::resource('ingredients', IngredientController::class)->except('show');
    Route::resource('menus', MenuController::class)->except('show');
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/live', [LiveController::class, 'show'])->name('live');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/content', [ContentController::class, 'index'])->name('content.index');
    Route::post('/content/generate', [ContentController::class, 'generate'])->name('content.generate');
    Route::post('/analytics/ai', [AnalyticsController::class, 'ai'])->name('analytics.ai');
    Route::get('/restock', [RestockController::class, 'index'])->name('restock.index');
    Route::post('/restock/{ingredient}', [RestockController::class, 'receive'])->name('restock.receive');
    Route::get('/pricing', [PricingController::class, 'index'])->name('pricing.index');
    Route::post('/pricing/ai', [PricingController::class, 'ai'])->name('pricing.ai');
    Route::post('/pricing/{menu}', [PricingController::class, 'apply'])->name('pricing.apply');
});

require __DIR__.'/auth.php';
