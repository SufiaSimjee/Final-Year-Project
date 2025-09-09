<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Models\User;
use Illuminate\Support\Facades\URL;

// ------------------- Login Routes -------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// ------------------- Authenticated Routes -------------------
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Email Verification Notice
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    // Resend verification email
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'Verification link sent!');
    })->name('verification.send');
});

// ------------------- Email Verification (Signed, No Auth Required) -------------------
Route::get('/email/verify/{id}/{hash}', function ($id, $hash, Request $request) {
    $user = User::findOrFail($id);

    // Validate signed URL
    if (!URL::hasValidSignature($request)) {
        abort(403, 'Invalid or expired verification link.');
    }

    // Verify the hash
    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        abort(403, 'Invalid verification link.');
    }

    // Mark email as verified
    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return redirect('/login')->with('status', 'Email verified successfully! You can now log in.');
})->name('verification.verify');

// ------------------- Admin Employee Management -------------------
Route::middleware(['auth', 'admin'])->group(function () {
    // Create employee
    Route::get('/admin/create-employee', [RegisteredUserController::class, 'createForAdmin'])
        ->name('admin.create-employee');
    Route::post('/admin/store-employee', [RegisteredUserController::class, 'storeForAdmin'])
        ->name('admin.store-employee');

    // Employee list
    Route::get('/admin/list-employee', [RegisteredUserController::class, 'index'])
        ->name('admin.list-employee');

    // Edit employee
    // Route::get('/admin/employee/{id}/edit', [RegisteredUserController::class, 'editForAdmin'])
    //     ->name('admin.edit-employee');
    // Route::put('/admin/employee/{id}', [RegisteredUserController::class, 'updateForAdmin'])
    //     ->name('admin.update-employee');

    // Delete employee
    Route::delete('/admin/employee/{id}', [RegisteredUserController::class, 'destroyForAdmin'])
        ->name('admin.delete-employee');
});

// ------------------- Password Reset -------------------
Route::middleware('guest')->group(function () {
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
});
