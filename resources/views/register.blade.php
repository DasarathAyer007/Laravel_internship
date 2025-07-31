@extends('layout.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <form action="{{route('register.submit') }}" method="POST" class="bg-white p-8 rounded-xl shadow-md w-full max-w-md space-y-6">
        @csrf

        <h2 class="text-2xl font-bold text-center text-green-700">Register</h2>

        <!-- Username -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input type="text" name="name" id="name" placeholder="Enter your username"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
            <x-error-msg field='name'/>
        
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="text" name="email" id="email" placeholder="example@mail.com"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
             <x-error-msg field='email'/>
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter password"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
             <x-error-msg field='password'/>
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Re-enter password"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit"
                class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition font-semibold shadow">
                Register
            </button>
        </div>
    </form>
</div>

@stop