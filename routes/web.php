<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\FormController;




Route::get('/home',[SiteController::class,'show_home']);

Route::get('/profile/{user}',[UserController::class,'show_dashboard'])->name('profile');

Route::redirect('/','/home');

Route::get('/home/profile/{user}',function($user){
    return redirect()->route('profile',['user'=>$user]);
});


Route::view('/signup','signup');
Route::post('/signup-form',[UserController::class ,'signup']);


//form Hanldling
Route::get('/form',[FormController::class,'show_form']);
Route::post('/form-submit',[FormController::class,'submit_form']);