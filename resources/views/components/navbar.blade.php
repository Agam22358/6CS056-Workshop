<nav class="bg-gray-900 px-4 py-3 text-white sm:px-6">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="/" class="text-lg font-semibold tracking-tight hover:text-blue-200">
            {{ config('app.name', 'Training Institute') }}
        </a>
        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-blue-200' : '' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-800 text-blue-200' : '' }}">
                    Students
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium hover:bg-red-700">
                        Log Out
                    </button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800 text-blue-200' : '' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800 text-blue-200' : '' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
