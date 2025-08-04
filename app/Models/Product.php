<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Catogery;

class Product extends Model
{

    protected $fillable = [
        'name','catogery_id','price'
    ];


    function catogery(){
        return $this->belongsTo(Catogery::class);
    }
    
}
