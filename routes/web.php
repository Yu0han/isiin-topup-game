<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentWebhookController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/game/{game}', [GameController::class, 'show'])->name('games.show');
Route::post('/game/{game}/order', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');

Route::get('/cek-pesanan', [OrderController::class, 'lookup'])->name('orders.lookup');
Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/pesanan/{order}/status', [OrderController::class, 'status'])->name('orders.status');
Route::post('/pesanan/{order}/simulasi-bayar', [OrderController::class, 'simulatePayment'])->name('orders.simulate');

Route::post('/webhooks/payment', PaymentWebhookController::class)
    ->withoutMiddleware(PreventRequestForgery::class)
    ->name('webhooks.payment');
