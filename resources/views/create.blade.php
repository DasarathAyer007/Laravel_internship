@extends('app')

@section('title', 'Add New Product')

@section('content')
<div class="max-w-xl mx-auto mt-8 p-6 bg-white shadow rounded">
    <h1 class="text-2xl font-semibold mb-6">Add New Product</h1>

    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700">Product Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full mt-1 px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Category</label>
            <select name="catogery_id" class="w-full mt-1 px-4 py-2 border rounded">
                <option value="">Select Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('catogery_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('catogery_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Price</label>
            <input type="number" name="price" value="{{ old('price') }}"
                class="w-full mt-1 px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300">
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">quantity</label>
            <input type="number" name="quantity" value="{{ old('quantity') }}"
                class="w-full mt-1 px-4 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300">
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700">Image</label>
            <input type="file" name="image" class="w-full mt-1">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('product.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Cancel
            </a>
            <button type="submit"
                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                Save Product
            </button>
        </div>
    </form>
</div>
@endsection
