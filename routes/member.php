<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Member\MemberDashboardController;
use App\Http\Controllers\Member\WalletController;
use App\Http\Controllers\Member\NetworkController;
use App\Http\Controllers\Member\OrderController;

Route::middleware(['web', 'auth'])
    ->prefix('member')
    ->group(function () {

        Route::get('/dashboard', [MemberDashboardController::class, 'index'])
            ->name('member.dashboard');

        Route::get('/wallet', [WalletController::class, 'index'])
            ->name('member.wallet');

        Route::get('/network', [NetworkController::class, 'tree'])
            ->name('member.network');
    });



        Route::middleware(['web', 'auth'])
            ->prefix('member')
            ->group(function () {

        Route::get('/products', [OrderController::class, 'products'])->name('member.products');
        Route::post('/checkout', [OrderController::class, 'checkout'])->name('member.checkout');
        Route::get('/orders', [OrderController::class, 'orders'])->name('member.orders');
    });
