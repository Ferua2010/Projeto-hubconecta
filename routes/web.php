<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogItemController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/agendamentos');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Área administrativa protegida por middleware de autenticação
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('membros', MemberController::class)
        ->names('members')->parameters(['membros' => 'member'])->except('show');

    Route::resource('catalogo', CatalogItemController::class)
        ->names('catalog')->parameters(['catalogo' => 'item'])->except('show');

    Route::patch('agendamentos/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::resource('agendamentos', BookingController::class)
        ->names('bookings')->parameters(['agendamentos' => 'booking']);
});
