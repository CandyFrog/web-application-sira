<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WargaDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminWargaController;
use App\Http\Controllers\AdminLetterController;
use App\Http\Controllers\AdminComplaintController;
use App\Http\Controllers\AdminDueController;

// Public Landing Page (Auto-redirect ke Dashboard jika sudah login)
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('warga.dashboard');
    }
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Common Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Warga Protected Routes
    Route::middleware(['role:warga'])->prefix('warga')->name('warga.')->group(function () {
        Route::get('/unverified', [WargaDashboardController::class, 'unverified'])->name('unverified');

        Route::middleware(['warga.verified'])->group(function () {
            Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');
            Route::get('/profile', [WargaDashboardController::class, 'profile'])->name('profile');
            
            // Letters
            Route::get('/letters', [WargaDashboardController::class, 'letters'])->name('letters');
            Route::post('/letters', [WargaDashboardController::class, 'storeLetter'])->name('letters.store');

            // Complaints
            Route::get('/complaints', [WargaDashboardController::class, 'complaints'])->name('complaints');
            Route::post('/complaints', [WargaDashboardController::class, 'storeComplaint'])->name('complaints.store');

            // Dues
            Route::get('/dues', [WargaDashboardController::class, 'dues'])->name('dues');
            Route::post('/dues/{due}/pay', [WargaDashboardController::class, 'storePaymentProof'])->name('dues.pay');
        });
    });

    // Admin Protected Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Warga Management
        Route::get('/warga', [AdminWargaController::class, 'index'])->name('warga');
        Route::post('/warga', [AdminWargaController::class, 'store'])->name('warga.store');
        Route::post('/warga/{user}/verify', [AdminWargaController::class, 'verify'])->name('warga.verify');
        Route::put('/warga/{user}', [AdminWargaController::class, 'update'])->name('warga.update');
        Route::delete('/warga/{user}', [AdminWargaController::class, 'destroy'])->name('warga.destroy');

        // Letter Requests
        Route::get('/letters', [AdminLetterController::class, 'index'])->name('letters');
        Route::post('/letters/{letter}/approve', [AdminLetterController::class, 'approve'])->name('letters.approve');
        Route::post('/letters/{letter}/reject', [AdminLetterController::class, 'reject'])->name('letters.reject');
        Route::get('/letters/{letter}/print', [AdminLetterController::class, 'print'])->name('letters.print');

        // Complaints
        Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints');
        Route::post('/complaints/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.status');

        // Dues Management
        Route::get('/dues', [AdminDueController::class, 'index'])->name('dues');
        Route::post('/dues/generate', [AdminDueController::class, 'generateMonthly'])->name('dues.generate');
        Route::post('/dues/store', [AdminDueController::class, 'storeSingle'])->name('dues.store');
        Route::post('/dues/{due}/toggle', [AdminDueController::class, 'togglePayment'])->name('dues.toggle');
    });
});
