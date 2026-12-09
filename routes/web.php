<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('catalog.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])
        ->middleware('can:create,'.Product::class)
        ->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])
        ->middleware('can:create,'.Product::class)
        ->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->middleware('can:update,product')
        ->name('products.edit');
    Route::patch('/products/{product}', [ProductController::class, 'update'])
        ->middleware('can:update,product')
        ->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('can:delete,product')
        ->name('products.destroy');

    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->middleware('can:create,'.Category::class)
        ->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->middleware('can:create,'.Category::class)
        ->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
        ->middleware('can:update,category')
        ->name('categories.edit');
    Route::patch('/categories/{category}', [CategoryController::class, 'update'])
        ->middleware('can:update,category')
        ->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->middleware('can:delete,category')
        ->name('categories.destroy');
});

require __DIR__.'/auth.php';
