@extends("layout.app")

@section("title","Home Page")

@section('content')

<x-banner msg="this is banner in home page" class="bg-blue-500"/>


<h1>Home page</h1>

<div class="max-w-md mx-auto my-10 p-6 bg-white shadow-md rounded-lg text-center space-y-4">

    <h3 class="text-xl font-semibold text-gray-800">
        Click here to see the downloaded and integrated template
    </h3>

    <a href="/adminn">
        <button class="bg-blue-600 text-white px-6 py-2 rounded-md font-medium hover:bg-blue-700 transition duration-200 shadow">
            ADMIN Dashboard
        </button>
    </a>

</div>





@endsection