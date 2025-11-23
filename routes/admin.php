<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminMemberController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Admin\NetworkController;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [AdminProfileController::class, 'update'])->name('profile.update');

        // CRUD
        Route::resource('products', ProductController::class);
        Route::resource('members', AdminMemberController::class);
        Route::resource('wallet', WalletController::class);
        Route::resource('network', NetworkController::class)->only(['index', 'show']);
    });
