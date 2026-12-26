<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Course</h1>
        <form action="{{ route('courses.store') }}" method="POST" class="grid gap-5">
        @csrf

            <x-form-input label="Name" name="name" />
            <x-form-textarea label="Description" name="description" />
            <div class="grid gap-5 md:grid-cols-2">
                <x-form-input label="Duration (weeks)" name="duration" type="number" min="1" />
                <x-form-input label="Fee" name="fee" type="number" min="0" step="0.01" />
            </div>
            <x-form-select label="Difficulty" name="difficulty">
                <option value="">-- Select --</option>
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" @selected(old('difficulty') === $level)>
                        {{ $level }}
                    </option>
                @endforeach
            </x-form-select>

            <div>
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                Active
            </label>
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Back</a>
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Course</button>
            </div>
        </form>
    </div>
</x-layouts.app>