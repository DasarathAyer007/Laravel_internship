
@extends("app")

@section("title","Home Page")

@section('content')

<x-banner msg="this is banner in home page" class="home"/>


<h1 class="text-3xl font-bold text-center text-blue-700 mt-10 mb-6">This is Home Page</h1>

<div class="flex flex-col justify-center gap-4 items-center">
    <h1 class="text-lg font-semibold text-gray-700">ONLY this part works</h1>
    <h1 class="text-lg font-semibold text-gray-700">CRUD User</h1>
    
    <ul class="">
        <li>
            <a href="/user/" 
               class="bg-white shadow-md  px-6 py-4 block  rounded-md text-blue-600 font-medium transition-all duration-200 hover:bg-blue-100 hover:text-blue-800 hover:shadow-sm">
                Users
            </a>
        </li>
    </ul>
</div>

@endsection