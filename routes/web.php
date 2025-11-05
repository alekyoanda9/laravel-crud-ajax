<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/api/products', [ProductController::class, 'getProductsData'])->name('products.getList');
Route::post('/api/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/api/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::put('/api/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/api/products/{id}', [ProductController::class, 'destroy']);