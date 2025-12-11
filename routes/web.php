<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StockController;

// Authentication Routes
Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    return view('dashboard');
})->name('dashboard');

// Protected Routes with Named Routes
Route::resource('products', ProductController::class)->names([
    'index' => 'products.index',
    'create' => 'products.create',
    'store' => 'products.store',
    'show' => 'products.show',
    'edit' => 'products.edit',
    'update' => 'products.update',
    'destroy' => 'products.destroy',
]);

Route::resource('stores', StoreController::class)->names([
    'index' => 'stores.index',
    'create' => 'stores.create',
    'store' => 'stores.store',
    'show' => 'stores.show',
    'edit' => 'stores.edit',
    'update' => 'stores.update',
    'destroy' => 'stores.destroy',
]);

Route::resource('stocks', StockController::class)->names([
    'index' => 'stocks.index',
    'create' => 'stocks.create',
    'store' => 'stocks.store',
    'show' => 'stocks.show',
    'edit' => 'stocks.edit',
    'update' => 'stocks.update',
    'destroy' => 'stocks.destroy',
]);
