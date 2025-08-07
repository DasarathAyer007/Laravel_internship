<nav class="bg-gray-900 text-white shadow px-6 py-3">
  <div class="container mx-auto flex items-center justify-between">
    <a href="/" class="text-2xl font-bold tracking-wide hover:text-indigo-400 transition">MySite</a>
    <ul class="flex space-x-10 text-lg font-semibold">
      <li><a href="/home" class="hover:text-indigo-400 transition">Home</a></li>
      <li><a href="/about" class="hover:text-indigo-400 transition">About Us</a></li>

     @auth
     <li>
        <span class="border-r-4 border-white pr-2">
               {{auth()->user()->role}}
        </span>
        <span>
            {{auth()->user()->name}}
        </span>
   
      
     </li>
        <li>
           
                <a href="{{ url('/logout') }}" class="text-red-600 hover:text-red-800 transition cursor">
                    Logout
                </a>
        
        </li>
    @endauth

    @guest
        <li>
            <a href="{{ url('/login') }}" class="hover:text-indigo-400 transition">
                Login
            </a>
        </li>
        <li>
            <a href="{{ url('/signup') }}" class="bg-indigo-600 hover:bg-indigo-700 px-5 py-1 rounded-md transition text-white">
                Signup
            </a>
        </li>
    @endguest




    </ul>
  </div>
</nav>
