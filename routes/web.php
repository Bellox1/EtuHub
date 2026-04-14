<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'handleLogin'])->name('login.handle');
Route::post('/login/otp/verify', [AuthController::class, 'verifyOtp'])->name('login.otp.verify');
Route::post('/login/password', [AuthController::class, 'loginWithPassword'])->name('login.password');

Route::get('/set-password', [AuthController::class, 'showSetPassword'])->name('auth.set-password');
Route::post('/set-password', [AuthController::class, 'setPassword'])->name('auth.set-password.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\SuperAdminController;

// Dashboard redirects
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'superadmin') return redirect()->route('superadmin.etablissements.index');
        return auth()->user()->role === 'admin' 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('student.dashboard');
    })->name('dashboard');

    // SuperAdmin Routes
    Route::middleware(['role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/etablissements', [SuperAdminController::class, 'index'])->name('etablissements.index');
        Route::get('/etablissements/create', [SuperAdminController::class, 'create'])->name('etablissements.create');
        Route::post('/etablissements', [SuperAdminController::class, 'store'])->name('etablissements.store');
    });

    // Chat Routes
    Route::get('/chat/{channel?}', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/{channel}/send', [ChatController::class, 'sendMessage'])->name('chat.send');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/import', [AdminController::class, 'import'])->name('import');
        Route::post('/configure', [AdminController::class, 'configure'])->name('configure');
    });

    // Student Routes
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    });
});
