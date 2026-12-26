<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Student</h1>
        <form action="{{ route('students.store') }}" method="POST" class="grid gap-5">
        @csrf

            <x-form-input label="Name" name="name" />
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Phone" name="phone" />
            <x-form-textarea label="Address" name="address" />
            <x-form-input label="Date of Birth" name="date_of_birth" type="date" />
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Back</a>
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Student</button>
            </div>
        </form>
    </div>
</x-layouts.app>