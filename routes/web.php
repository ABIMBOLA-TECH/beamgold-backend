<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

// 🌐 Static view routes
Route::view('/', 'welcome');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('/profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// 🛍️ Public product listing route (Blade view)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// 🔍 Dynamic product filtering (AJAX for frontend grid)
Route::get('/products/filter', [ProductController::class, 'filter'])->name('products.filter');

// 🛒 Cart routes
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// 🔐 Admin-only product management routes
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// 🔐 Auth routes (login, register, etc.)
require __DIR__.'/auth.php';
