<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Rules\EmailValidate;
use app\Models\User;
use App\Http\Requests\FormValidate;

class FormController extends Controller
{
    function show_form(){
        return view('form');
    }

    function submit_form(FormValidate $request){

    //        $request->validate([
    //         'first_name'=>'required|max:10|min:5',
    //         'last_name'=>'required|min:3|max:10',
    //         'username'=>'required|min:4|max:15',
    //         'email'=>['required', new EmailValidate],
    //         'password'=>'required|confirmed',
    //         'profile_picture'=>'required|file|max:2048'
    // ],[
    //     'first_name.required'=>"username hal",
    //     'first_name.max'=>"user name thulo vayo 10 vhanda",
    //     'first_name.min'=>"user name sanno vayo",
    //     'email.email'=>"email hal k halya"
        
    // ]);

        $info =[];
        $info['first_name']=$request->input('first_name');
        $info['last_name']=$request->input('last_name');
        $info['username']=$request->input('username');
        $info['email']=$request->input('email');
        $info['password']=$request->input('password');
        $info['password_confirmation']=$request->input('password_confirmation');
        $info['profile_picture_path']=$request->file('profile_picture')->store('profile_pictures', 'public');
        
        


        return view('signupinfo',["info"=>$info]);
        
    }
}
