<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OtpController;

// -----------------------------
// 🔹 Public Routes
// -----------------------------
Route::get('/', function () {
    return redirect()->route('items.login.show');
});

Route::get('/signup', [AuthController::class, 'showSignup'])->name('items.signup.show');
Route::post('/items/signup', [AuthController::class, 'storeSignup'])->name('items.signup.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('items.login.show');
Route::post('/items/login', [AuthController::class, 'storeLogin'])->name('items.login.store');

// -----------------------------
// 🔐 OTP Routes (NEW)
// -----------------------------
Route::get('/otp', [OtpController::class, 'showForm'])->name('otp.form');
Route::post('/otp-verify', [OtpController::class, 'verify'])->name('otp.verify');

// -----------------------------
// 🔹 Index Route (Protected by Auth + OTP)
// -----------------------------
Route::get('/index', [ItemController::class, 'index'])
    ->middleware(['auth','otp'])
    ->name('items.index');

// -----------------------------
// 🔹 Authenticated User Routes
// -----------------------------
Route::middleware(['auth','otp'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [ItemController::class, 'dashboard'])->name('dashboard');

    // -----------------------------
    // 🛒 Cart Routes
    // -----------------------------
    Route::post('/cart/add/{id}', [ItemController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [ItemController::class, 'showCart'])->name('cart.show');
    Route::delete('/cart/{id}', [ItemController::class, 'removeFromCart'])->name('cart.destroy');
    Route::post('/cart/buy', [ItemController::class, 'buy'])->name('cart.buy');

    // -----------------------------
    // 🚪 Logout
    // -----------------------------
    Route::post('/logout', function () {
        auth()->logout();
        session()->flush(); // OTP clear
        return redirect()->route('items.login.show')->with('success', 'Logged out successfully!');
    })->name('logout');

    // -----------------------------
    // 🧑‍💼 Admin Routes (Admin Only)
    // -----------------------------
    Route::middleware('admin')->group(function () {

        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy');
    });
});

// -----------------------------
// 🔹 Admin User Management
// -----------------------------
Route::middleware(['auth','admin','otp'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('admin.users');
    Route::post('/admin/users/{id}/role', [AdminController::class, 'changeRole'])->name('admin.changeRole');
    Route::post('/admin/users/{id}/status', [AdminController::class, 'changeStatus'])->name('admin.changeStatus');
});

// -----------------------------
// 🔹 Orders (User)
// -----------------------------
Route::middleware(['auth','otp'])->group(function () {

    Route::post('/cart/place-order', [OrderController::class, 'placeOrder'])->name('orders.place');

    Route::get('/orders/my', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::get('/orders/view/{id}', [OrderController::class, 'viewOrder'])->name('orders.view');
});

// -----------------------------
// 🔹 Orders (Admin)
// -----------------------------
Route::middleware(['auth','admin','otp'])->group(function () {

    Route::get('/orders/manage', [OrderController::class, 'allOrders'])->name('orders.manage');
    Route::post('/orders/update-status/{id}', [OrderController::class, 'updateOrderStatus'])->name('orders.updateStatus');
    Route::get('/admin/order/{id}', [OrderController::class, 'adminViewOrder'])->name('admin.order.view');
});
