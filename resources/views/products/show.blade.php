@extends('app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">{{ $product->name }}</h1>

        <p><strong>Price:</strong> Rs. {{ $product->price }}</p>
        <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
        <p><strong>Added By:</strong> {{ $product->user->name ?? 'Unknown' }}</p>

        <a href="{{ route('products.index') }}" class="inline-block mt-4 text-blue-600 hover:underline">⬅ Back to List</a>
    </div>
@endsection
