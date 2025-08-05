<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\UserController;


Route::get('user/add',[UserController::class,'add']);
Route::get('user/getall',[UserController::class,'getAll']);

Route::get('product_query', [ProductController::class, 'query_builder']);

Route::resource('product', ProductController::class);

