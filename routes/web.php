<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::view('/', 'index');

Route::view('/about', 'about');

Route::view('/product', 'product');

Route::view('/contact', 'contact');

Route::view('/admin/dashboard', 'admin/dashboard');

Route::get('/admin/products', [ProductController::class, 'showProducts'])
    ->name('admin.products.table');

Route::view('/admin/add-product', 'admin/addProduct')
    ->name('admin.products.create');

    // Route for creating a product

Route::post('/admin/products', [ProductController::class, 'store'])
    ->name('admin.products.store');

  // Display the edit form (GET request)
Route::get('/admin/{product}/update-product',
    [ProductController::class, 'editProduct']
)->name('admin.products.edit');

// Update the product (PUT request)
Route::put('/admin/{product}',
    [ProductController::class, 'updateProduct']
)->name('admin.products.update');


// Route for deleting a product
Route::delete('/admin/{product}', [ProductController::class, 'deleteProduct'])
    ->name('admin.products.delete');

