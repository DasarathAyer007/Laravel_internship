<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('home',["products"=>Product::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('create',['categories'=>Category::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|max:20',
            'price'=>'required',
            'image'=>'required|image|max:5000',
            'catogery_id'=>'required',
            'quantity'=>'required'
    ]);

        $image_path=$request->file('image')->store('uploads','public');
        $product=Product::create([
            'name'=>$request->input('name'),
            'price'=>$request->input('price'),
            'catogery_id'=>$request->input('catogery_id'),
            'quantity'=>$request->input('quantity'),
    ]);

        $product->image_path()->create([
        'url' => $image_path
    ]);

        return redirect()->route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        return Product::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('edit',["product"=>Product::find($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $request->validate([
            'name'=>'required|max:20',
            'price'=>'required',
    ]);
        $product=Product::find($id);
        $product->name=$request->input('name');
        $product->price=$request->input('price');
        $product->save();

        return redirect()->route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product=Product::find($id);
        $image_path=$product->image_path;
        Storage::disk('public')->delete($image_path);
        
        $product->delete();
        return redirect()->route('product.index');
    }

    public function query_builder(){

        // $product=DB::table('products')->count();
        // $product=DB::table('products')->max("price");
        // $product=DB::table('products')->avg("price");
        // $product=DB::table('products')->select('name','price as product_price')->get();
        // $product=DB::table('products')->select(DB::raw(' name '))->get();
        $product=DB::table('products')->selectRaw('name , price as product_price')->get();
        $product=DB::table('products')->whereRaw('price > ?',[99])->get();
        $product=DB::table('products')->whereLike('name',  'c%')->get();
        return response()->json($product);
    }
}
