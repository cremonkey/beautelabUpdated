<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\StorageController;

// Storage route for serving images directly from storage (no symlink needed)
Route::get('/media/{path}', [StorageController::class, 'serveImage'])
    ->where('path', '.*')
    ->name('storage.image');

// Default route - redirect to English
Route::get('/', function () {
    return redirect('/en');
});

// Multilingual routes
Route::middleware(['locale'])->group(function () {
    // English routes
    Route::prefix('en')->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('en.home');
        Route::get('/about', [AboutController::class, 'index'])->name('en.about');
        Route::get('/products', [ProductController::class, 'index'])->name('en.products');
        Route::get('/products/{slug}', [ProductController::class, 'show'])->name('en.product.details');
        Route::get('/research', [ResearchController::class, 'index'])->name('en.research');
        
        Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('en.contact');
        Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('en.contact.submit');
    });
    
    // French routes
    Route::prefix('fr')->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('fr.home');
        Route::get('/about', [AboutController::class, 'index'])->name('fr.about');
        Route::get('/products', [ProductController::class, 'index'])->name('fr.products');
        Route::get('/products/{slug}', [ProductController::class, 'show'])->name('fr.product.details');
        Route::get('/research', [ResearchController::class, 'index'])->name('fr.research');
        
        Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('fr.contact');
        Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('fr.contact.submit');
    });
});
