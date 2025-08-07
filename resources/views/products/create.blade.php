@extends('app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-semibold mb-4">Add New Product</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-4 mb-4 rounded">
                <ul class="list-disc pl-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Name:</label>
                <input type="text" name="name" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium">Price:</label>
                <input type="number" step="0.01" name="price" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <div>
                <label class="block font-medium">Quantity:</label>
                <input type="number" name="quantity" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Save</button>
            <a href="{{ route('products.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
@endsection
