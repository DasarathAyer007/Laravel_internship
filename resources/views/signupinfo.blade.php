@extends('app')

@section('content')

<h1>Form DATA</h1>

<div>
   
 @isset ($info)
    <div>
        @foreach ($info as $key=>$value )
            <h4>{{"$key : $value"}}</h4>

            @if ($key=="profile_picture_path")

            <img src="{{ asset('/storage/'.$value) }}" alt="">
                
            @endif
        @endforeach
    </div>
    
@endisset

@stop