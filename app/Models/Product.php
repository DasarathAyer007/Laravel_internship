<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Product extends Model
{

    protected $fillable = [
        'name',
        'price',
          'quantity',
          'catogery_id',
        
    ];
    public function catogery(){
        return $this->belongsTo('App\Models\Category');
    }

     public function image_path()
    {
        return $this->morphOne('App\Models\Image', 'imagable');
    }

    public function users()
    {
         return $this->belongsToMany(User::class,'orders');
    }

}
