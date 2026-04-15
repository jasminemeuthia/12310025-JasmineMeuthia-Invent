<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\AccountController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware(['auth'])->group(function () {

    // --- ROLE: ADMIN ---
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/index', [CategoryController::class, 'index'])->name('admin.index');
        Route::post('/admin/store', [CategoryController::class, 'store'])->name('admin.store');
        Route::put('/admin/update/{id}', [CategoryController::class, 'update'])->name('admin.update');
        Route::delete('/admin/categories/{id}', [AdminController::class, 'destroy'])->name('categories.destroy');

        // Export Excel Admin (Semua Route Export Admin)
        Route::get('/admin/categories/export', [AccountController::class, 'exportCategories'])->name('admin.export.categories');
        Route::get('/admin/items/export', [AccountController::class, 'exportItems'])->name('admin.export.items');
        Route::get('/admin/lendings/export', [AccountController::class, 'exportLendings'])->name('admin.export.lendings');

        Route::get('/admin/adminacc', [AccountController::class, 'adminIndex'])->name('admin.adminacc');
        Route::get('/admin/staffacc', [AccountController::class, 'staffIndex'])->name('admin.staffacc');

        Route::get('/admin/items', [AdminController::class, 'items'])->name('admin.items');
        Route::post('/admin/items/store', [AdminController::class, 'storeItem'])->name('items.store');
        Route::put('/admin/items/update/{id}', [AdminController::class, 'updateItem'])->name('items.update');
        Route::get('/admin/items/{id}/lendings', [AdminController::class, 'lendingDetails'])->name('admin.items.lending-details');
        Route::delete('/admin/items/{id}', [AdminController::class, 'destroyItem'])->name('admin.items.destroy');
    });

    // --- ROLE: STAFF ---
    Route::middleware(['role:staff'])->group(function () {
        Route::get('/staff/lending', [LendingController::class, 'index'])->name('staff.lending');
        Route::post('/staff/lending/store', [LendingController::class, 'store'])->name('lending.store');
        Route::post('/staff/lending/return/{id}', [LendingController::class, 'returnItem'])->name('lending.return');
        Route::post('/staff/lending/update/{id}', [LendingController::class, 'update'])->name('lending.update');
        Route::delete('/staff/lending/delete/{id}', [LendingController::class, 'destroy'])->name('lending.delete');

        // Export Excel Staff
        Route::get('/staff/lending/export', [AccountController::class, 'exportLendings'])->name('staff.export.lendings');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
