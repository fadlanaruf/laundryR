<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaundryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Klien Routes
    Route::middleware('ensure.klien')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/laundry', [LaundryController::class, 'index'])->name('laundry.index');
        Route::get('/laundry/create', [LaundryController::class, 'create'])->name('laundry.create');
        Route::post('/laundry', [LaundryController::class, 'store'])->name('laundry.store');
        Route::get('/laundry/{laundry}', [LaundryController::class, 'show'])->name('laundry.show');
    });

    // Admin Routes
    Route::prefix('admin')->middleware('ensure.admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
        
        Route::prefix('laundry')->group(function () {
            Route::get('/', [LaundryController::class, 'index'])->name('admin.laundry.index');
            Route::get('/create', [LaundryController::class, 'create'])->name('admin.laundry.create');
            Route::post('/', [LaundryController::class, 'store'])->name('admin.laundry.store');
            Route::get('/{laundry}', [LaundryController::class, 'show'])->name('admin.laundry.show');
            Route::get('/{laundry}/edit', [LaundryController::class, 'edit'])->name('admin.laundry.edit');
            Route::put('/{laundry}', [LaundryController::class, 'update'])->name('admin.laundry.update');
            Route::patch('/{laundry}/status', [LaundryController::class, 'updateStatus'])->name('admin.laundry.updateStatus');
            Route::delete('/{laundry}', [LaundryController::class, 'destroy'])->name('admin.laundry.destroy');
        });
    });

    // Profile Routes (Both Admin & Klien)
    Route::prefix('profile')->group(function () {
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('profile.update');
    });
});
