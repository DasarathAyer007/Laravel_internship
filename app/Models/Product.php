<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'quantity', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
