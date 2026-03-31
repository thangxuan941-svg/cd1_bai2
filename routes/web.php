<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::patch('/products/{product}/stock', [ProductController::class, 'updateStock'])->name('products.updateStock');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
