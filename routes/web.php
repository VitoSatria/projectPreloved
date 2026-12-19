<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListingController;

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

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
});
