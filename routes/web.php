<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BienController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ContratController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocataireController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisiteurController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('biens', BienController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('locataires', LocataireController::class);
    Route::resource('contrats', ContratController::class);
    Route::resource('paiements', PaiementController::class);
    Route::resource('visiteurs', VisiteurController::class);
    Route::resource('users', UserController::class);
});
