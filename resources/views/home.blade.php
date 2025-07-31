
@extends("layout.app")

@section("title","Home Page")

@section('content')

<x-banner msg="this is banner in home page" class="home"/>

<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-xl shadow-md text-center space-y-4">

    <h5 class="text-2xl font-bold text-gray-800">Week 2 : Day 3</h5>
    <span class="text-gray-600 text-lg">Authentication</span>

    <div class="flex justify-center gap-4 pt-4">
        <a href="login">
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition duration-200 shadow">
                Login
            </button>
        </a>
        <a href="register">
            <button class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-200 shadow">
                Registration
            </button>
        </a>
    </div>

</div>

<h1>Home page</h1>
@endsection