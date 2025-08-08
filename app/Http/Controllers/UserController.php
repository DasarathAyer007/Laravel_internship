<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use App\Rules\EmailValidate;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
class UserController extends Controller
{
  
    function show_dashboard($username){

        return view('profile',["username"=>$username]);
    }

    function signUp(Request $request){

        $request->validate([
            'first_name'=>'required|max:10|min:5',
            'last_name'=>'required|min:3|max:10',
            'username'=>'required|min:4|max:15',
            'email'=>['required', new EmailValidate],
            'password'=>'required|confirmed'
    ],[
        'first_name.required'=>"username hal",
        'first_name.max'=>"user name thulo vayo 10 vhanda",
        'first_name.min'=>"user name sanno vayo",
        'email.email'=>"email hal k halya"
        
    ]);

        $info =[];
        $info['first_name']=$request->input('first_name');
        $info['last_name']=$request->input('last_name');
        $info['username']=$request->input('username');
        $info['email']=$request->input('email');
        $info['password']=$request->input('password');
        $info['password_confirmord']=$request->input('password_confirmord');
        
        

        return view('signupinfo',["info"=>$info]);


        $to="dasarathayer4@gmail.com";
        $msg="kdjfkdjk";
        $subject="welcome mail";

        Mail::to($to)->send(new WelcomeEmail($data));

        
    }
    function emailSend(){
        
    }


}
