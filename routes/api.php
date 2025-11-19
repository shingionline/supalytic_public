<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\AppAuthController;
use App\Http\Controllers\AppUserController;
use App\Http\Controllers\AppAddressController;
use App\Http\Controllers\AppProductController;

// logged out
Route::post('/login', [AppAuthController::class, 'login']);
Route::post('/register', [AppAuthController::class, 'register']);
Route::post('/check-token', [AppAuthController::class, 'checkToken']);

Route::post('/check-tracking', [WebController::class, 'check_tracking']);
Route::post('/new-visitor', [WebController::class, 'new_visitor']);

// product
Route::prefix('/product')->group(function () {
    Route::get('/latest', [AppProductController::class, 'latest']);
    Route::post('/search', [AppProductController::class, 'search']);
});

// logged in
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AppUserController::class, 'user']);
    Route::post('/user/save', [AppUserController::class, 'save']);
    Route::post('/logout', [AppAuthController::class, 'logout']);

    // addresses
    Route::prefix('/address')->group(function () {
        Route::get('/list', [AppAddressController::class, 'list']);
        Route::get('/selected', [AppAddressController::class, 'selected']);
        Route::post('/choose', [AppAddressController::class, 'choose']);
        Route::post('/add', [AppAddressController::class, 'add']);
        Route::post('/update', [AppAddressController::class, 'update']);
        Route::post('/update-shipping', [AppAddressController::class, 'update_shipping']);
        Route::post('/delete', [AppAddressController::class, 'delete']);
    });

});

