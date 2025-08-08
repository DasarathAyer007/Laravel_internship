<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
      /**
    * Display a listing of the resource.
    */
   public function index()
   {
       $product = Product::all();
       return $product;
   }

   /**
    * Store a newly created resource in storage.
    */
   public function store(Request $request)
   {
       $name=$request->name;
       $price=$request->price;
       $quantity=$request->quantity;

      
       $product = Product::create([
           'name' => $name,
           'price'=>$price,
           'quantity'=>$quantity
       ]);


       return response()->json([
           'message' => 'product created successfully',
           'data' => $product
       ], 201);
      
   }

   /**
    * Display the specified resource.
    */
   public function show(string $id)
   {
       return Product::find($id);
   }

   /**
    * Update the specified resource in storage.
    */
   public function update(Request $request, string $id)
   {

    
       $name=$request->name;
       $catogery_id=$request->catogery;
       $price=$request->price;

       $product=Product::find($id);
       $product->name=$name;
       $product->catogery_id=$catogery_id;
       $product->price=$price;
       $product->save();

   }

   /**
    * Remove the specified resource from storage.
    */
   public function destroy(string $id)
   {
       $product=Product::find($id);
       $product->delete();
   }
}



