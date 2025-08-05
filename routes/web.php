<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;


Route::get('product_query', [ProductController::class, 'query_builder']);

Route::resource('product', ProductController::class);

