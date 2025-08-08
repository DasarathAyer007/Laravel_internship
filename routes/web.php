<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;




Route::get('/',[SiteController::class,'show_home']);

Route::get('/login',[UserController::class,'loginform']);
Route::post('/login',[UserController::class,'login']);

Route::get('/signup',[UserController::class,'signupform']);
Route::post('/signup',[UserController::class,'signup']);

Route::get('/logout',[UserController::class,'logout']);
