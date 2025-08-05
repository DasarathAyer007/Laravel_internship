@extends('app')

@section('title', 'All Products')

@section('content')
<div class="max-w-6xl mx-auto p-4">
    <h1 class="text-3xl font-bold mb-6">All Products</h1>

    <a href="{{ route('product.create') }}" class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        + Add New Product
    </a>

    <table class="w-full border border-gray-300 text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Price</th>
                <th class="p-2 border">Picture</th>
                <th class="p-2 border">Edit</th>
                <th class="p-2 border">Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="p-2 border">{{ $product->id }}</td>
                    <td class="p-2 border">{{ $product->name }}</td>
                    <td class="p-2 border">Rs. {{ $product->price }}</td>
                    <td class="p-2 border">
                        @if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path->url) }}" class="h-16 w-16 object-cover" alt="Product Image">
                        @else
                            <span class="text-gray-400">{{ asset('storage/'.$product->image_path) }}</span>
                        @endif
                    </td>
                    <td class="p-2 border">
                        <a href="{{ route('product.edit', $product->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    </td>
                    <td class="p-2 border">
                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
