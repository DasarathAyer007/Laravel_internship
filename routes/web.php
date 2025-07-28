<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;

Route::get('/home',[SiteController::class,'show_home']);
Route::redirect('/','/home');

Route::view('/signup','signup');
Route::post('/signup-form',[UserController::class ,'signup']);





 //restfull routing
Route::redirect('user/index' ,'user/');
Route::prefix('/user')->group(function(){
   
    Route::get('/',[UserController::class,'index'])->name('user.index');
     Route::get('/show/{id}',[UserController::class,'show'])->name('user.show');

    Route::get('/create',[UserController::class,'create'])->name('user.create');
    Route::post('/store',[UserController::class,'store'])->name('user.store');
    
   
    Route::get('/edit/{id}',[UserController::class,'edit'])->name('user.edit');
    Route::put('/update/{id}',[UserController::class,'update'])->name('user.update');

    Route::delete('/delete/{id}',[UserController::class,'destroy'])->name('user.destroy');
    
});

//  Route::resource('/user', UserController::class);