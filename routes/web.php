<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Common Routes
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Admin Routes

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('/users', [AdminUserController::class,'index'])->name('admin.users');

    Route::get('/users/{user}', [AdminUserController::class,'show'])->name('admin.users.show');

    Route::delete('/users/{user}', [AdminUserController::class,'destroy'])->name('admin.users.destroy');

});

Route::middleware(['auth','admin'])->group(function () {

    Route::get('/admin/dashboard',[AdminController::class,'dashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/users',[AdminUserController::class,'index'])
        ->name('admin.users');

    Route::get('/admin/orders',[AdminOrderController::class,'index'])
        ->name('admin.orders');

    Route::patch(
        '/admin/orders/{id}/status',
        [AdminOrderController::class,'updateStatus']
    )->name('admin.orders.updateStatus');

    Route::resource('/admin/products', ProductController::class)
        ->names('admin.products');

});
// Product Routes

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// Cart Routes

Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

Route::get('/cart', [CartController::class, 'view'])->name('cart.view');

Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');



Route::post('/checkout', [CheckoutController::class, 'checkout'])
    ->name('cart.checkout')
    ->middleware('auth');

Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Buy Now Route

Route::post('/buy-now/{id}', [CheckoutController::class, 'buyNow'])
    ->name('buy.now')
    ->middleware('auth');

// Order Routes

Route::get('/orders/{id}', [OrderController::class, 'show'])
    ->name('orders.show')
    ->middleware('auth');

Route::patch('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])
    ->name('admin.orders.updateStatus')
    ->middleware(['auth', 'admin']);

require __DIR__ . '/auth.php';