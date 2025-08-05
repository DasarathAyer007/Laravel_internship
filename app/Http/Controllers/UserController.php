<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use App\Rules\EmailValidate;
use App\Models\User;
class UserController extends Controller
{
  
  public function add(){
    $user=User::insert([
        "name"=>"dasarath",
        "email"=>"something@amil.com",
        "password"=>"onethewdkj"
  ]);
    return $user;
  }

  public function getAll(){
    $user =User::all();

    return $user;
  }

}
