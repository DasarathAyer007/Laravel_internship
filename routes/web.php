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


// Route::get('/adminn', function () {

//     return view('admin.index');
// });
// Route::get('/adminn/dashboard', function () {

//     return view('admin.dashboard');
// });

// Route::get('/adminn/tables', function () {

//     return view('admin.tables');
// });



Route::prefix('/adminn')->group(function(){
        Route::get('/', function () {

            return view('admin.index');
        });

        Route::get('/dashboard', function () {

            return view('admin.dashboard');
        });

        Route::get('/tables', function () {

            return view('admin.tables');
        });

});


Route::view('/signup','signup');
Route::post('/signup-form',[UserController::class ,'signup']);