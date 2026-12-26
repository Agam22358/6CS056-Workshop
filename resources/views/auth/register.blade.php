<x-layouts.app title="Register">
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>
        <form method="POST" action="{{ route('register') }}" class="grid gap-5">
            @csrf
            <x-form-input label="Name" name="name" required />
            <x-form-input label="Email" name="email" type="email" required />
            <x-form-input label="Password" name="password" type="password" required />
            <x-form-input label="Confirm Password" name="password_confirmation" type="password" required />
            <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Register
            </button>
        </form>
        <p class="mt-5 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">Login</a>
        </p>
    </div>
</x-layouts.app>
