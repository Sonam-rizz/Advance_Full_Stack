<nav class="bg-gray-900 px-4 py-4 text-white sm:px-6">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-wide">Training Institue</a>

        <div class="flex flex-wrap items-center gap-2 sm:gap-4">
        
    @auth
        <a href="{{ route('students.index') }}" class="rounded px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : '' }}">Students</a>

        <a href="{{ route('courses.index') }}" class="rounded px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : '' }}">Courses</a>

        <span class="px-3 py-2 text-sm text-gray-300">Welcome {{ auth()->user()->name }}</span>

        <form action="{{ route('users.logout') }}" method="POST">
            @csrf

            <button type="submit" class="cursor-pointer rounded px-3 py-2 hover:bg-gray-700">Logout</button>
        </form>
    @endauth

    @guest
        <a class="rounded px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 font-semibold' : '' }}" href="{{ route('login') }}">Login</a>
        
        <a class="rounded px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('users.register') ? 'bg-gray-700 font-semibold' : '' }}" href="{{ route('users.register') }}">Register</a>
    @endguest
    
        </div>
    </div>
</nav>
