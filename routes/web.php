<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\JenisSepedaController;
use App\Http\Controllers\SepedaController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Routes
    Route::get('/penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan.index');
    Route::get('/penyewaan/returned', [PenyewaanController::class, 'returnedIndex'])->name('penyewaan.returned');
    Route::get('/penyewaan/create', [PenyewaanController::class, 'create'])->name('penyewaan.create');
    Route::post('/penyewaan', [PenyewaanController::class, 'store'])->name('penyewaan.store');
    Route::get('/penyewaan/{penyewaan}', [PenyewaanController::class, 'show'])->name('penyewaan.show');
    Route::get('/penyewaan/{penyewaan}/return', [PenyewaanController::class, 'returnForm'])->name('penyewaan.return');
    Route::post('/penyewaan/{penyewaan}/return', [PenyewaanController::class, 'returnBike'])->name('penyewaan.return-bike');
    Route::get('/penyewaan/{penyewaan}/payment', [PenyewaanController::class, 'paymentForm'])->name('penyewaan.payment');
    Route::post('/penyewaan/{penyewaan}/payment', [PenyewaanController::class, 'processPayment'])->name('penyewaan.process-payment');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Jenis Sepeda Management
    Route::resource('jenis-sepeda', JenisSepedaController::class);

    // Sepeda Management
    Route::resource('sepeda', SepedaController::class);

    // Penyewaan Management
    Route::get('/admin/penyewaan', [PenyewaanController::class, 'adminIndex'])->name('admin.penyewaan.index');
});
