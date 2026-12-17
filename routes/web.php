<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// واجهة المتجر التي يراها الزبائن
Route::get('/', [StorefrontController::class, 'index'])->name('home');

Auth::routes(['reset' => false, 'verify' => false, 'confirm' => false]);

// لوحة الإدارة
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    Route::resource('products', ProductController::class)
        ->except(['show']);
});
