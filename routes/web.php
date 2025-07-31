<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;




Route::get('/home',[SiteController::class,'show_home']);



Route::redirect('/','/home');

// Route::get('/home/profile/{user}',function($user){
//     return redirect()->route('profile',['user'=>$user]);
// });


// Route::view('/signup','signup');
// Route::post('/signup-form',[UserController::class ,'signup']);

Route::middleware('auth')->group(function(){
    Route::get('/profile',[UserController::class,'show_dashboard'])->name('profile');
});
Route::view('/register', 'register')->name('register.form');
Route::post('/register-form', [UserController::class, 'register'])->name('register.submit');

// Login routes
Route::view('/login', 'login')->name('login');
Route::post('/login-form', [UserController::class, 'login'])->name('login.submit');



Route::get('/logout', [UserController::class, 'logout']);