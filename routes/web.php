<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::get('/', [ProductController::class, 'index']);
Route::get('/products', [ProductController::class, 'products']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/checkout/{id}', [ProductController::class, 'checkout']);
Route::get('/category/{slug}', [ProductController::class, 'category']);
Route::get('/contact', function() {
    return view('contact');
});
Route::get('/profile', function() {
    return "Halaman Profil (Coming Soon)";
});
Route::get('/history', function() {
    return view('history');
});

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/admin/dashboard', [AdminController::class, 'index']);
Route::get('/admin/units', [AdminController::class, 'units']);
Route::get('/admin/trips', [AdminController::class, 'trips']);
Route::get('/admin/orders', [AdminController::class, 'orders']);
Route::get('/admin/reports', [AdminController::class, 'reports']);

