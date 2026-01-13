<?php

use Illuminate\Support\Facades\Route;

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

