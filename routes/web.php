<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index']);
Route::get('/products', [ProductController::class, 'products']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/category/{slug}', [ProductController::class, 'category']);
Route::get('/contact', function() {
    return view('contact');
});
Route::get('/cart', function() {
    return view('cart');
});
Route::get('/profile', function() {
    return "Halaman Profil (Coming Soon)";
});

Route::get('/login', [AuthController::class, 'showLogin']);
Route::get('/register', [AuthController::class, 'showRegister']);

Route::get('/admin/dashboard', [AdminController::class, 'index']);
Route::get('/admin/units', [AdminController::class, 'units']);
Route::get('/admin/trips', [AdminController::class, 'trips']);
Route::get('/admin/orders', [AdminController::class, 'orders']);
Route::get('/admin/reports', [AdminController::class, 'reports']);

