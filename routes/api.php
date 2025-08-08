<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('products', ProductController::class)->middleware('auth:sanctum');


Route::post('user/login',[UserController::class,'login'])->name('login');
Route::post('user/signup',[UserController::class,'signup']);

Route::post('user/logout', [UserController::class,'logout'])->middleware('auth:sanctum');