@extends('app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <form action="{{url('/login') }}" method="POST" class="bg-white p-8 rounded-lg shadow w-full max-w-md space-y-5">
        @csrf

        <h2 class="text-2xl font-semibold text-center text-gray-800">Login</h2>

        <!-- Username -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Enter your username"
                class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <x-error-msg field="name" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter password"
                class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <x-error-msg field="password" />
        </div>

        <!-- Submit -->
        <div>
            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition font-semibold">
                Login
            </button>
        </div>
    </form>
</div>
@stop
