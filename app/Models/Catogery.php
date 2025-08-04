<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Catogery extends Model
{
    
    protected $fillable = [
        'name',
    ];
    function product(){
        return $this->hasMany(Product::class);
    }
}
