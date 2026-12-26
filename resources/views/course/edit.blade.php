<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>
        <form action="{{ route('courses.update', $course) }}" method="POST" class="grid gap-5">
        @csrf
        @method('PUT')

            <x-form-input label="Name" name="name" :value="$course->name" />
            <x-form-textarea label="Description" name="description" :value="$course->description" />
            <div class="grid gap-5 md:grid-cols-2">
                <x-form-input label="Duration (weeks)" name="duration" type="number" :value="$course->duration" min="1" />
                <x-form-input label="Fee" name="fee" type="number" :value="$course->fee" min="0" step="0.01" />
            </div>
            <x-form-select label="Difficulty" name="difficulty" :value="$course->difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                        {{ $level }}
                    </option>
                @endforeach
            </x-form-select>

            <div>
            <input type="hidden" name="is_active" value="0">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))>
                Active
            </label>
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Back</a>
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Course</button>
            </div>
        </form>
    </div>
</x-layouts.app>