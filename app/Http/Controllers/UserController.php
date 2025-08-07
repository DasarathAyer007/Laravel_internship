<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Rules\EmailValidate;
use App\Models\User;

class UserController extends Controller
{
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:2|confirmed',
        ]);

        
        $user=User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role'=>'customer'
        ]);

        Auth::login($user);

        return redirect('/products');
    }


    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('name', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended('/products');
        }

        return back()->withErrors([
            'name' => 'Invalid credentials',
        ])->withInput();
    }


    function loginform(){
        return view('login');
    }
    function signupform(){
        return view('signup');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
