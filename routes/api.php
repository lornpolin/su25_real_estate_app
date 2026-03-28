<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Super Admin Routes
    Route::middleware('role:super-admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return response()->json(['message' => 'Welcome Super Admin']);
        });
    });

    // Agent Routes
    Route::middleware('role:agent,super-admin')->group(function () {
        Route::get('/agent/dashboard', function () {
            return response()->json(['message' => 'Welcome Agent or Super Admin']);
        });
    });
});
