<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\TestSageController;

// Redirection
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// Protected
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
    Route::get('/factures/{id}', [FactureController::class, 'show'])->name('factures.show');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Test Sage
    Route::get('/test-sage', [TestSageController::class, 'test'])->name('test.sage');
    
    // Placeholders
    Route::get('/contacts', function() { return view('contacts'); })->name('contacts.index');
    Route::get('/articles', function() { return view('articles'); })->name('articles.index');
    Route::get('/profile', function() { return view('profile'); })->name('profile');
});
