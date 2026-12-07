<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\LiveController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RestockController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    // staf nggak punya dashboard, lempar ke halaman kerjanya
    if (! $user->isPemilik()) {
        return redirect()->route($user->homeRoute());
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // pemilik saja
    Route::middleware('role:pemilik')->group(function () {
        Route::resource('menus', MenuController::class)->except('show');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::post('/analytics/ai', [AnalyticsController::class, 'ai'])->name('analytics.ai');
        Route::get('/content', [ContentController::class, 'index'])->name('content.index');
        Route::post('/content/generate', [ContentController::class, 'generate'])->name('content.generate');
        Route::get('/pricing', [PricingController::class, 'index'])->name('pricing.index');
        Route::post('/pricing/ai', [PricingController::class, 'ai'])->name('pricing.ai');
        Route::post('/pricing/{menu}', [PricingController::class, 'apply'])->name('pricing.apply');
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
    });

    // pemilik dan staf gudang
    Route::middleware('role:pemilik,gudang')->group(function () {
        Route::resource('ingredients', IngredientController::class)->except('show');
        Route::get('/restock', [RestockController::class, 'index'])->name('restock.index');
        Route::post('/restock/{ingredient}', [RestockController::class, 'receive'])->name('restock.receive');
        Route::get('/live', [LiveController::class, 'show'])->name('live');
    });

    // pemilik dan kasir
    Route::middleware('role:pemilik,kasir')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    });
});

require __DIR__.'/auth.php';