@extends('app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">All Products</h1>

            @auth
                @can('create',\App\Models\Product::class)
                    <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Add Product</a>

                @endcan

               
                <a href="{{ route('products.viewown',auth()->user()->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ View Own Product</a>
            

            @endauth

        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 mb-4 rounded">
                {{ session('success') }}
        </div>
        @endif

        <table class="w-full bg-white rounded shadow">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Price</th>
                    <th class="p-3 text-left">Quantity</th>
                    <th class="p-3 text-left">Added By</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr class="border-t">
                    <td class="p-3">{{ $product->name }}</td>
                    <td class="p-3">Rs. {{ $product->price }}</td>
                    <td class="p-3">{{ $product->quantity }}</td>
                    <td class="p-3">{{ $product->user->name ?? 'Unknown' }}</td>
                    <td class="p-3 space-x-2">
                        <a href="{{ route('products.show', $product->id) }}" class="text-blue-600 hover:underline">View</a>

                         @can('update',$product)
                            <a href="{{ route('products.edit', $product->id) }}" class="text-yellow-600 hover:underline">Edit</a>

                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        {{-- @endcan --}}
                        {{-- @elsecan(auth()->user()->role === 'customer' && $product->user_id === auth()->id())
                          <a href="{{ route('products.edit', $product->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline" onclick="return confirm('Delete your product?')">Delete</button>
                            </form> --}}
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-3 text-center text-gray-500">No products available.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
