@extends("app")
@section('content')
<div class="bg-gradient-to-r from-blue-100 to-purple-100 flex items-center justify-center min-h-screen px-4">
    <form action="{{ route('user.update',$user->id) }}" method="post" class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        @method('PUT')
        @csrf
        <h2 class="text-3xl font-bold text-center text-blue-700 mb-6">Edit User</h2>

    

        <!-- Name Field -->
        <div class="mb-5">
            <label for="name" class="block text-gray-600 font-semibold mb-1">Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your name" value="{{ $user->name }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
        </div>

        <!-- Email Field -->
        <div class="mb-6">
            <label for="email" class="block text-gray-600 font-semibold mb-1">Email</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" value="{{ $user->email }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-all duration-300">
            Submit
        </button>
    </form>
</div>
@stop