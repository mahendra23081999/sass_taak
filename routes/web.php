<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ShopifyController;
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');


// Rout::get('/get-all-product',[ShopifyController::class,'GetAllProduct'])->('product');

Route::get('/get-all-product', [ShopifyController::class,'GetAllProduct'])->name('product');

Route::delete('product/{id}', [ShopifyController::class,'deleteProduct']);

