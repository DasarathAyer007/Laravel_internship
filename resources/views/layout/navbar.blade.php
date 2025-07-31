<nav class="bg-gray-900 text-white shadow px-6 py-3">
  <div class="container mx-auto flex items-center justify-between">
    <a href="/" class="text-2xl font-bold tracking-wide hover:text-indigo-400 transition">MySite</a>
    <ul class="flex space-x-10 text-lg font-semibold">
      <li><a href="/home" class="hover:text-indigo-400 transition">Home</a></li>
      <li><a href="/about" class="hover:text-indigo-400 transition">About Us</a></li>


      @guest
        
    
      <li><a href="/login" class="hover:text-indigo-400 transition">Login</a></li>
      <li>
        <a href="/register" class="bg-indigo-600 hover:bg-indigo-700 px-5 py-1 rounded-md transition">
          Signup
        </a>
      </li>
        @endguest
     @auth
    <div class="ml-auto flex items-center  bg-white rounded-full p-2">
        <a href="/profile" 
           class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition duration-200">
            {{ Auth::user()->name }}
        </a>
    </div>
@endauth
    </ul>
  </div>
</nav>
