<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AuthUser;




Route::get('/',[SiteController::class,'show_home']);


Route::get('signup',[UserController::class,'signupform']);
Route::post('signup',[UserController::class,'signup']);

Route::get('login',[UserController::class,'loginform']);
Route::post('login',[UserController::class,'login'])->name('login');

Route::get('logout',[UserController::class,'logout']);



Route::middleware('auth')->group(function(){
    Route::resource('products', ProductController::class);
});

Route::get('products-own/{id}', [ProductController::class, 'viewown'])->name('products.viewown')->middleware('role:customer'); 



























// // Route::middleware('role:reader')->group(function () {
// //     Route::get('products', [ProductController::class, 'index'])->name('products.index');
// //     Route::get('products/{id}', [ProductController::class, 'show'])->name('products.show');
// // });


// Route::middleware('role:customer')->group(function () {
//     // Route::get('products', [ProductController::class, 'index'])->name('products.index');
//     Route::get('products-own/{id}', [ProductController::class, 'viewown'])->name('products.viewown');  // put this first
//     Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
//     Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
//     Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
//     Route::post('products', [ProductController::class, 'store'])->name('products.store');
//     Route::delete('products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
// });


//    // Admin - full access to all operations
//     Route::middleware('role:admin')->group(function () {
//         Route::get('products', [ProductController::class, 'index'])->name('products.index');
//         Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
//         Route::post('products', [ProductController::class, 'store'])->name('products.store');
//         Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
//         Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
//         Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
//         Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
//     });

//     // Customer - CRUD on own data only (same routes but role middleware and ownership checked in controller)
//     Route::middleware('role:customer')->group(function () {
//         Route::get('products', [ProductController::class, 'index'])->name('products.index');
//         Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
//         Route::post('products', [ProductController::class, 'store'])->name('products.store');
//         Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
//         Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
//         Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
//         Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
//     });

//     // Reader - only viewing allowed (index and show)
//     Route::middleware('role:reader')->group(function () {
//         Route::get('products', [ProductController::class, 'index'])->name('products.index');
//         Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
//     });
