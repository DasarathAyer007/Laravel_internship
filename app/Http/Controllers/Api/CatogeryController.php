<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Catogery;

class CatogeryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $catogery=Catogery::all();
        return $catogery;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $name=$request->name;
       $catogery = Catogery::create([
        'name' => $name
    ]);

    
        return response()->json([
            'message' => 'Category created successfully',
            'data' => $catogery
        ], 201);
        
                                                                     
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Catogery::find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
