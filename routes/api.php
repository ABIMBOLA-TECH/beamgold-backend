<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\WalletController;

// 📝 Public routes for registration and login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/admin/login', [AdminAuthController::class, 'login']); // Admin login

// 🔁 Password reset routes
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);

// 🔐 Authenticated user routes (requires Sanctum token)
Route::middleware(['auth:sanctum'])->group(function () {
    // ✅ User profile routes
    Route::get('/user', [UserController::class, 'profile']);
    Route::put('/user', [UserController::class, 'update']);

    // 🚪 Logout with token cleanup
    Route::post('/logout', function (Request $request) {
        $user = $request->user();
        $user->tokens()->where('created_at', '<', now()->subMinutes(15))->delete();
        $user->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    });

    // 🔍 Role check
    Route::get('/check-role', function (Request $request) {
        return response()->json([
            'is_admin' => $request->user()->is_admin
        ]);
    });

    // 🧑‍💼 User dashboard routes
    Route::get('/dashboard/profile', [ProfileController::class, 'show']);
    Route::put('/dashboard/profile', [ProfileController::class, 'update']);
    Route::get('/dashboard/orders', [DashboardController::class, 'orders']);
    Route::get('/dashboard/wishlist', [DashboardController::class, 'wishlist']);
    Route::get('/dashboard/orders/{order}', [DashboardController::class, 'show']);


    // 🛒 Cart routes
    Route::post('/cart/add', [CartController::class, 'addToCart']);

    // 🧾 Protected order route
    Route::post('/checkout', [OrderController::class, 'store']);

    // 💼 Wallet routes (user)
    Route::get('/wallet', [WalletController::class, 'index']);
    Route::post('/wallet/initiate', [WalletController::class, 'initiateFunding']);
    Route::post('/wallet/confirm', [WalletController::class, 'confirmFunding']);
});

// 🛡️ Admin-only routes (strict protection)
Route::middleware(['auth:sanctum', \App\Http\Middleware\AdminOnly::class])
    ->prefix('admin')
    ->group(function () {
        // 🧑‍💼 Admin dashboard and user management
        Route::get('/dashboard', [AdminController::class, 'index']);
        Route::get('/users', [AdminController::class, 'users']);
        Route::get('/orders', [AdminController::class, 'orders']);

        // 🛍️ Product CRUD
        Route::get('/products', [AdminController::class, 'products']);
        Route::post('/products', [AdminController::class, 'storeProduct']);
        Route::get('/products/{id}', [AdminController::class, 'showProduct']); // ✅ Added for editing
        Route::put('/products/{id}', [AdminController::class, 'updateProduct']);
        Route::delete('/products/{id}', [AdminController::class, 'deleteProduct']);

        // 💼 Wallet management
        Route::get('/wallets', [WalletController::class, 'adminIndex']);
        Route::post('/wallets/fund', [WalletController::class, 'adminFund']);
        Route::post('/wallets/reverse', [WalletController::class, 'adminReverse']);
    });

// 🛍️ Public product routes
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/filter', [ProductController::class, 'filter']);
Route::get('/products', [ProductController::class, 'apiIndex']);
Route::get('/products/{product}', [ProductController::class, 'show']);

// 🧾 Public payment routes
Route::post('/verify-payment', [OrderController::class, 'verifyPayment']);
Route::post('/webhook/paystack', [WebhookController::class, 'handlePaystack']);
