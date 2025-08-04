<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CatogeryController;
use App\Http\Controllers\Api\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::get('/',function(){
//     return ["hello"=>"man"];
// });

Route::apiResource('catogery', CatogeryController::class);
// /Route::put('/product/{id}', [ProductController::class, 'update']);
Route::apiResource('product', ProductController::class);