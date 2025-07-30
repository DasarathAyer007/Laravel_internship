@extends("app")

@section('title',"Signup")

@section('navbar')
{{-- no navbar --}}
@endsection

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
  
    <a href="{{ url('/') }}" class="absolute top-4 left-4 flex items-center text-blue-600 hover:text-blue-800">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back
    </a>

    <section class="w-full max-w-lg bg-white shadow-lg rounded-2xl p-8 border border-gray-200">
        <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">Form handling and Validating with File UPload</h2>

<form action="/form-submit" method="POST" enctype="multipart/form-data" class="space-y-6">            @csrf

            <!-- First & Last Name -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex flex-col w-full">
                    <label class="text-sm text-gray-700 mb-1" for="first_name">First Name</label>
                    <input 
                        type="text" 
                        name="first_name" 
                        id="first_name"
                        value="{{ old('first_name') }}"
                        placeholder="Enter first name"
                        class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 {{ $errors->first('first_name') ? 'border-red-500 text-red-600' : 'border-gray-300' }}"
                    >
                    <x-error-msg field='first_name'/>
                </div>

                <div class="flex flex-col w-1/3">
                    <label class="text-sm text-gray-700 mb-1" for="last_name">Last Name</label>
                    <input 
                        type="text" 
                        name="last_name" 
                        id="last_name"
                        value="{{ old('last_name') }}"
                        placeholder="Enter last name"
                        class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 {{ $errors->first('last_name') ? 'border-red-500 text-red-600' : 'border-gray-300' }}"
                    >
                    <x-error-msg field='last_name'/>
                </div>
            </div>

            <!-- Username -->
            <div class="flex flex-col">
                <label class="text-sm text-gray-700 mb-1" for="username">Username</label>
                <input 
                    type="text" 
                    name="username" 
                    id="username"
                    value="{{ old('username') }}"
                    placeholder="Choose a username"
                    class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 {{ $errors->first('username') ? 'border-red-500 text-red-600' : 'border-gray-300' }}"
                >
                <x-error-msg field='username'/>
            </div>

            <!-- Email -->
            <div class="flex flex-col">
                <label class="text-sm text-gray-700 mb-1" for="email">Email</label>
                <input 
                    type="text" 
                    name="email" 
                    id="email"
                    value="{{ old('email') }}"
                    placeholder="example@mail.com"
                    class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 {{ $errors->first('email') ? 'border-red-500 text-red-600' : 'border-gray-300' }}"
                >
                <x-error-msg field='email'/>
            </div>

            <!-- Password -->
            <div class="flex flex-col">
                <label class="text-sm text-gray-700 mb-1" for="password">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    placeholder="Enter password"
                    class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 {{ $errors->first('password') ? 'border-red-500 text-red-600' : 'border-gray-300' }}"
                >
                <x-error-msg field='password'/>
            </div>

            <!-- Confirm Password -->
            <div class="flex flex-col">
                <label class="text-sm text-gray-700 mb-1" for="password_confirmation">Confirm Password</label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation"
                    placeholder="Re-type your password"
                    class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 {{ $errors->first('password_confirmation') ? 'border-red-500 text-red-600' : 'border-gray-300' }}"
                >
                <x-error-msg field='password_confirmation'/>
            </div>

            <!-- File Upload -->
<div class="flex flex-col">
    <label class="text-sm text-gray-700 mb-1" for="profile_picture">Profile Picture</label>
    <input 
        type="file" 
        name="profile_picture" 
        id="profile_picture"
        class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md cursor-pointer bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
    >
    <x-error-msg field='profile_picture'/>
</div>

            <!-- Submit -->
            <div class="flex justify-center">
                <input 
                    type="submit" 
                    value="Submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-md shadow-sm transition duration-150 ease-in-out"
                >
            </div>
        </form>
    </section>
</div>


@isset ($info)
    <div>
        @foreach ($info as $key=>$value )
            <h4>{{"$key : $value"}}</h4>

            @if ($key=="profile_picture_path")

            <img src="{{ asset('/storage/'.$value) }}" alt="">
                
            @endif
        @endforeach
    </div>
    
@endisset


@stop