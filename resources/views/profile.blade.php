@extends('layout.app')
 @php($username=Auth::user()->name )

@section('title',$username)


@section('content')

    <h1>profile page {{$username}}</h1>


    <a href="/logout">
    
    <button>Logout</button></a>
@stop


