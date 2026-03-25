<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InvoiceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// **Authentication Routes**
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// **Home Routes**
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/about', [HomeController::class, 'about'])->name('home.about');

// **Dashboard Route (Redirect Berdasarkan Role)**
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'merchant') {
            return redirect()->route('merchant.dashboard');
        }
        return redirect()->route('customer.dashboard');
    })->name('dashboard');
});

// **Merchant Routes (Hanya Merchant yang Bisa Akses)**
Route::middleware(['auth', 'role:merchant'])->group(function () {
    Route::get('/merchant/dashboard', [MerchantController::class, 'index'])->name('merchant.dashboard');
    Route::post('/merchant/profile', [MerchantController::class, 'updateProfile'])->name('merchant.profile.update');
    Route::put('/merchant/profile', [MerchantController::class, 'updateProfile'])->name('merchant.profile.update');
    Route::get('/merchant/profile', [MerchantController::class, 'editProfile'])->name('merchant.profile');

    Route::put('/merchant/orders/{id}/complete', [OrderController::class, 'completeOrder'])->name('merchant.orders.complete');
    Route::put('/merchant/orders/{id}/cancel', [OrderController::class, 'cancelOrder'])->name('merchant.orders.cancel');
    Route::get('/merchant/orders', [OrderController::class, 'merchantOrders'])->name('merchant.orders.index');
    Route::get('/merchant/orders/{id}', [OrderController::class, 'merchantOrderDetail'])->name('merchant.orders.detail');

    // Route untuk melihat pesanan masuk
    Route::get('/merchant/orders', [OrderController::class, 'merchantOrders'])->name('merchant.orders.index');

    // Kelola Menu
    Route::get('/merchant/menu', [MenuController::class, 'index'])->name('merchant.menu.index');
    Route::get('/merchant/menu/create', [MenuController::class, 'create'])->name('merchant.menu.create');
    Route::post('/merchant/menu', [MenuController::class, 'store'])->name('merchant.menu.store');
    Route::get('/merchant/menu/{id}/edit', [MenuController::class, 'edit'])->name('merchant.menu.edit');
    Route::put('/merchant/menu/{id}', [MenuController::class, 'update'])->name('merchant.menu.update');
    Route::delete('/merchant/menu/{id}', [MenuController::class, 'destroy'])->name('merchant.menu.delete');
});

// **Customer Routes (Hanya Customer yang Bisa Akses)**
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', function () {
        return view('customer.dashboard'); // Pastikan file `customer/dashboard.blade.php` ada
    })->name('customer.dashboard');

    Route::put('/customer/invoices/{id}/complete', [InvoiceController::class, 'markAsCompleted'])->name('customer.invoice.complete');
    Route::get('/customer/catering', [HomeController::class, 'catering'])->name('customer.catering.index');
    Route::get('/customer/catering/{id}', [HomeController::class, 'cateringDetail'])->name('customer.catering.detail');

    // Order Routes
    Route::post('/customer/orders/{menu_id}/add', [OrderController::class, 'addToCart'])->name('customer.orders.add');
    Route::get('/customer/orders', [OrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/customer/orders/{id}', [OrderController::class, 'detail'])->name('customer.orders.detail');
    Route::delete('/customer/orders/{id}', [OrderController::class, 'destroy'])->name('customer.orders.delete');

    // Invoice Routes
    Route::get('/customer/invoices', [InvoiceController::class, 'index'])->name('customer.invoice.index');
    Route::get('/customer/invoices/{id}', [InvoiceController::class, 'detail'])->name('customer.invoice.detail');
});