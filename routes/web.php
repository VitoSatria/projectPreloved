<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Route katalog publik
Route::get('/catalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/catalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/catalog/{listing}', [CatalogController::class, 'show'])
    ->name('catalog.show');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Route khusus admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/verifications', [VerificationController::class, 'index'])
        ->name('admin.verifications.index');

    Route::get('/admin/verifications/{listing}', [VerificationController::class, 'show'])
        ->name('admin.verifications.show');

    Route::patch('/admin/verifications/{listing}/approve', [VerificationController::class, 'approve'])
        ->name('admin.verifications.approve');
    Route::patch(
        '/admin/verifications/{listing}/reject',
        [VerificationController::class, 'reject']
    )
        ->name('admin.verifications.reject');

    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users.index');
});

// Route khusus user
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/my-listings', [ListingController::class, 'index'])
        ->name('my-listings.index');

    Route::get('/my-listings/create', [ListingController::class, 'create'])
        ->name('my-listings.create');

    Route::post('/my-listings', [ListingController::class, 'store'])
        ->name('my-listings.store');

    Route::get('/my-listings/{listing}/edit', [ListingController::class, 'edit'])
        ->name('my-listings.edit');

    Route::put('/my-listings/{listing}', [ListingController::class, 'update'])
        ->name('my-listings.update');

    Route::patch('/my-listings/{listing}/submit', [ListingController::class, 'submit'])
        ->name('my-listings.submit');

    Route::patch('/my-listings/{listing}/archive', [ListingController::class, 'archive'])
        ->name('my-listings.archive');

    // Route shopping cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/{listing}', [CartController::class, 'store'])
        ->name('cart.store');

    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // Route checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get(
        '/checkout/success/{order}',
        [CheckoutController::class, 'success']
    )
        ->name('checkout.success');
    // Route riwayat transaksi
    Route::get('/my-purchases', [OrderController::class, 'purchases'])
        ->name('orders.purchases');
        
    Route::get('/my-sales', [OrderController::class, 'sales'])
        ->name('orders.sales');
        
    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');
        
    Route::patch('/orders/{order}/ship', [OrderController::class, 'ship'])
        ->name('orders.ship');
        
    Route::patch('/orders/{order}/complete', [OrderController::class, 'complete'])
        ->name('orders.complete');
});
