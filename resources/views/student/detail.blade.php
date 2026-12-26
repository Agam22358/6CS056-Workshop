<x-layouts.app title="Student Details">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Student Details</h1>
    </div>
    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><p class="text-sm text-gray-500">ID</p><p class="mt-1 font-semibold text-gray-900">{{ $student->id }}</p></div>
            <div><p class="text-sm text-gray-500">Name</p><p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p></div>
            <div><p class="text-sm text-gray-500">Email</p><p class="mt-1 font-semibold text-gray-900">{{ $student->email }}</p></div>
            <div><p class="text-sm text-gray-500">Phone</p><p class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</p></div>
            <div class="md:col-span-2"><p class="text-sm text-gray-500">Address</p><p class="mt-1 text-gray-900">{{ $student->address ?: 'No address' }}</p></div>
            <div><p class="text-sm text-gray-500">Date of Birth</p><p class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</p></div>
        </div>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-700">Edit Student</a>
            <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Back to Students</a>
        </div>
    </div>
</x-layouts.app>