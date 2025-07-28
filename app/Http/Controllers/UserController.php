<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        
        $users= DB::table('user')->get();
        return view('user.index',["users"=>$users]);
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   

        // dd("hdjkfhd");
        $id=$request->input('id');
        $name=$request->input('name');
        $email=$request->input('email');
   

        DB::table('user')->insert([
            "id"=>$id,
            "name"=>$name,
            "email"=>$email
    ]);


    return redirect()->route('user.index');


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user= DB::table('user')->find($id);
        return view('user.show',["user"=>$user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user= DB::table('user')->find($id);
        return view('user.edit',["user"=>$user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $affected = DB::table('user')
            ->where('id', $id)
            ->update(['name' => $request->name,'email'=>$request->email]);

        return redirect()->route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleted = DB::table('user')->where('id',$id)->Delete();
        return redirect()->route('user.index');
        //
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

        
    }
}
