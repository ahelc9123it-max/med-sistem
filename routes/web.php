<?php

use App\Http\Controllers\HoneyBatchController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::resource('honey-batches', HoneyBatchController::class);

Route::resource('products', ProductController::class);

Route::resource('orders', OrderController::class);
Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

Route::resource('order-itemss', OrderItemController::class);

Route::post('honey-batches', [HoneyBatchController::class, 'store'])->name('honey-batches.store');

Route::post('honey-batches/{honeyBatch}/products', [ProductController::class, 'storeFromBatch'])->name('honey-batches.products.store');
