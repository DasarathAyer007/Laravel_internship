
@extends("app")

@section("title","Home Page")

@section('content')

<x-banner msg="this is banner in home page" class="home"/>

<h1>Home page</h1>

<div class="max-w-md mx-auto my-10 p-6 bg-white shadow-lg rounded-xl text-center space-y-4">

    <h4 class="text-2xl font-bold text-gray-800">
        Week 2 : Day 2<br>
        <span class="text-blue-600">Form Handling and Form Validation</span>
    </h4>

    <a href="{{ url('form') }}">
        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200 shadow">
            Click Here
        </button>
    </a>

</div>
@endsection