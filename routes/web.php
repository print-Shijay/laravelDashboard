<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index']) ->name('home');

Route::get('/add-product-form', [ProductController::class, 'create'])->name('add-product-form');
Route::post('/add-product', [ProductController::class, 'store'])->name('add-product');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product-show');
Route::get('/dashboard/search', [ProductController::class, 'search'])->name('search');

Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product-edit');
Route::post('/product/update', [ProductController::class, 'update'])->name('product-update');

Route::get('/product/{id}/delete', [ProductController::class, 'destroy'])->name('product-delete');

