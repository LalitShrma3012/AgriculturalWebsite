<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;


// Route to get home page
Route::get('/', [ProductController::class, 'showPublicProducts']);


// Route to get about page
Route::view('/about', 'about');

// Route to get product page
Route::get('/product', [ProductController::class, 'showPublicProducts']);

// Route to get contact page
Route::view('/contact', 'contact');

// Route to store enquiries into database.
Route::post('/enquiry', [EnquiryController::class, 'store'])
    ->name('enquiry.store');

Route::get('/catalog', [ProductController::class, 'catalog'])->name('catalog.index');

Route::get('/catalog/{product}', [ProductController::class, 'detail'])->name('catalog.show');


Route::middleware(['admin.auth'])->group(function(){
    
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');


    // Route to get product table page
    Route::get('/admin/products', [ProductController::class, 'showProducts'])
        ->name('admin.products.table');


    // Route to get add product form page
    Route::view('/admin/add-product', 'admin/addProduct')
        ->name('admin.products.create');

    // Route for creating a product
    Route::post('/admin/products', [ProductController::class, 'store'])
        ->name('admin.products.store');

    // Route to get update product form page
    Route::get('/admin/{product}/update-product',
        [ProductController::class, 'editProduct']
    )->name('admin.products.edit');

    // Route to call update function for the product (PUT request)
    Route::put('/admin/{product}',
        [ProductController::class, 'updateProduct']
    )->name('admin.products.update');


    // Route for deleting a product
    Route::delete('/admin/{product}', [ProductController::class, 'deleteProduct'])
        ->name('admin.products.delete');


    // Route to display all customer enquiries
    Route::get('/admin/enquiries', [EnquiryController::class, 'showEnquiries'])
        ->name('admin.enquiries');

    Route::patch('/admin/enquiries/{enquiry}/resolve', [EnquiryController::class, 'resolve'])
    ->name('admin.enquiries.resolve');


});


Route::get('/admin/login', function () {
    return view('admin.auth.admin-login');
})->name('admin.login.form');

// Admin Authentication Routes

Route::post('/admin/register', [AdminAuthController::class, 'register'])
    ->name('admin.register');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');