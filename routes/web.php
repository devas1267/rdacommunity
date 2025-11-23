<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

// Load route groups
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/member.php';

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Payment Routes
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/process/{order}', [PaymentController::class, 'process'])->name('payment.process');
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('midtrans.callback');
