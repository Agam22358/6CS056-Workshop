<x-layouts.app title="Training Institute">
    <div class="mx-auto flex min-h-[60vh] max-w-3xl items-center justify-center text-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">Training Institute Management System</h1>
            <p class="mt-4 text-base text-gray-600">
                Manage courses and shared student records with secure authentication and role-based access.
            </p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('courses.index') }}" class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">View Courses</a>
                    <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">View Students</a>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Login</a>
                    <a href="{{ route('register') }}" class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Register</a>
                @endguest
            </div>
        </div>
    </div>
</x-layouts.app>
