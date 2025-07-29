<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;


Route::get('/',[SiteController::class,'show_home']);

//Passing data to view 
//Using ARRAY
// Route::get('/profile/{user}',function($user){
//     $id=1878173;
//     return view('profile',['user'=>$user,'id'=>$id]);
// });

//Using With Function
// Route::get('/profile/{user}',function($user){
//     $id=1878173;
//     return view('profile')->with('user',$user)
//                          ->with('id',$id);
// });

//Using Compact Function
// Route::get('/profile/{user}',function($user){
//     $id=1878173;
//     return view('profile',compact('user','id'));
// });


//Using Contoller
Route::get('/profile/{user}',[UserController::class,'show_dashboard']);



Route::view('/signup','signup');
Route::post('/signup-form',[UserController::class ,'signup']);