<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\TripController;

use App\Http\Controllers\ProfileController;

Route::get('/', [ProductController::class, 'index']);
Route::get('/products', [ProductController::class, 'products']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/unit-rental', [ProductController::class, 'unitRental'])->name('unit-rental');
Route::get('/paket-trip', [ProductController::class, 'paketTrip']);
Route::get('/videos', [ProductController::class, 'videos']);
Route::get('/category/{slug}', [ProductController::class, 'category']);
Route::get('/contact', function () {
    return view('contact');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/history', [ProfileController::class, 'history'])->name('history');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/picture', [ProfileController::class, 'updatePicture'])->name('profile.picture.update');
    Route::get('/checkout/{id}', [ProductController::class, 'checkout'])->name('checkout');
    Route::get('/order/{id}/get-token', [ProfileController::class, 'getToken'])->name('order.get-token');
    Route::post('/order/store', [ProfileController::class, 'storeOrder'])->name('order.store');
    Route::post('/order/cancel/{id}', [ProfileController::class, 'cancelOrder'])->name('order.cancel');
    Route::post('/order/upload-proof/{id}', [ProfileController::class, 'uploadProof'])->name('order.upload-proof');
    Route::get('/order/invoice/{id}', [ProfileController::class, 'invoice'])->name('order.invoice');
    Route::post('/order/review/{id}', [ProfileController::class, 'storeReview'])->name('order.review');
    Route::delete('/order/delete/{id}', [ProfileController::class, 'destroyOrder'])->name('order.destroy');
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('admin/units', UnitController::class)->names('admin.units');
    Route::resource('admin/trips', TripController::class)->names('admin.trips');
    Route::get('/admin/units-export', [UnitController::class, 'export'])->name('admin.units.export');
    Route::get('/admin/trips-export', [TripController::class, 'export'])->name('admin.trips.export');
    Route::resource('admin/videos', \App\Http\Controllers\Admin\VideoController::class)->names('admin.videos');
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    Route::get('/admin/orders/export', [AdminController::class, 'exportOrders'])->name('admin.orders.export');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::patch('/admin/users/{id}/reset', [AdminController::class, 'resetPassword'])->name('admin.users.reset');
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/reports/export', [AdminController::class, 'exportReports'])->name('admin.reports.export');
    Route::get('/admin/reports/{year}/{month}', [AdminController::class, 'reportDetails'])->name('admin.reports.details');
});

// Midtrans Callback (Exclude from CSRF)
Route::post('/api/midtrans/callback', [ProfileController::class, 'handleNotification'])->name('midtrans.callback');

// Data Fetching Tutorial Routes
use App\Http\Controllers\RentalController;
Route::get('/tutorial/rental', [RentalController::class, 'index'])->name('tutorial.rental');
Route::get('/tutorial/unit/{id}', [RentalController::class, 'show'])->name('tutorial.unit.show');

