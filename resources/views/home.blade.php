
@extends("app")

@section("title","Home Page")

@section('content')


<div class="p-4 bg-gray-100 text-center">
  <a href="{{ url('products') }}" 
     class="inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition">
    Products
  </a>
</div>

<h1>Home page</h1>
@endsection