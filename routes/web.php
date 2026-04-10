<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::fallback(function () {
    return response()->view('error404', [], 404);
});

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome'); 
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- KHUSUS ADMIN ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/users-export', [UserController::class, 'exportExcel'])->name('users.export');
        Route::get('/users-operator', [UserController::class, 'operator'])->name('users.operator');
        Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
        Route::resource('users', UserController::class)->except(['edit', 'update']);
        Route::resource('categories', CategoryController::class);
    });

    // --- KHUSUS OPERATOR ---
    Route::middleware('role:operator')->group(function () {
        Route::resource('lendings', LendingController::class)->except(['edit']);
    });

    // --- BISA DIAKSES KEDUANYA ---
    Route::middleware('role:admin,operator')->group(function () {
        Route::resource('items', ItemController::class);
        Route::get('/items-export', [ItemController::class, 'exportExcel'])->name('items.export');
        Route::get('/lendings', [LendingController::class, 'index'])->name('lendings.index');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');        
    });
});