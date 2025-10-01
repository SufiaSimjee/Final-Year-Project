<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;

// This route returns the authenticated user's information.
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Route to register a new admin user.
Route::post('/admin/store-admin', [RegisteredUserController::class, 'store']);


