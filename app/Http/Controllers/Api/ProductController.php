<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::with('catogery')->get();
        return ProductResource::collection($product);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $name=$request->name;
        $catogery_id=$request->catogery;
        $price=$request->price;

        
        $catogery = Product::create([
            'name' => $name,
            'catogery_id'=>$catogery_id,
            'price'=>$price
        ]);


        return response()->json([
            'message' => 'product created successfully',
            'data' => $catogery
        ], 201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new ProductResource( Product::find($id));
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
