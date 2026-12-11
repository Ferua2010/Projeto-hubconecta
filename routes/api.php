<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CatalogItemController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\RoomController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('members', MemberController::class)->only(['index', 'show']);
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::apiResource('catalog', CatalogItemController::class)->only(['index', 'show'])
        ->parameters(['catalog' => 'item']);
    Route::apiResource('bookings', BookingController::class)->only(['index', 'show', 'store']);
});
