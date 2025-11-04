<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::post('/store', [ProductController::class, 'store'])->name('products.store');
Route::post('/update', [ProductController::class, 'update'])->name('products.update');
