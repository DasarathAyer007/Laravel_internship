<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    function login(Request $request){
         $request->validate([
            'name'=>"required",
            "password"=>"required"
    ]);
        $user = User::where('name',$request->name)->first();
        if(!$user || !Hash::check($request->password,$user->password)){
            return response()->json([
                'result'=>"User not found"
        ]);
        }

        $token=$user->createToken("ksjdfkjd")->plainTextToken;

         return response()->json([
            'access_token' => $token,
        ]);
    }

    function signup(Request $request){
        $request->validate([
            'name'=>"required",
            "email"=>"required",
            "password"=>"required"
    ]);
        $user=User::create([
            "name"=>$request->input('name'),
            "email"=>$request->input('email'),
            "password"=>$request->input('name')

    ]);

    return response()->json([
               "status"=>"sucess",
         'name' => $user->name,
        'email' => $user->email,
    ]
 
    );

    }

    public function logout(Request $request){
          $request->user()->currentAccessToken()->delete();
                  return response()->json(
                      [
                          'status' => 'success',
                          'message' => 'User logged out successfully'
                      ]);
    }
}
