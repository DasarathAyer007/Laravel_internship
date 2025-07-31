@extends('layout.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <form action="{{ route('login.submit') }}" method="POST" class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm space-y-6">
        @csrf

        <h2 class="text-2xl font-bold text-center text-blue-700">Login</h2>

        <!-- Username -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input type="text" name="name" id="name"
                   placeholder="Enter your username"
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" id="password"
                   placeholder="Enter your password"
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition font-semibold shadow">
                Login
            </button>
        </div>
    </form>
</div>

@stop