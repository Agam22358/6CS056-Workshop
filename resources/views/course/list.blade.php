<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and search available courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
            Add Course
        </a>
    </div>

    <div class="mb-4 max-w-md">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..."
               class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">Active</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
            @forelse($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a class="font-medium text-blue-600 hover:text-blue-800" href="/courses/{{ $course->id }}">View</a>
                        <a class="ml-3 font-medium text-gray-700 hover:text-gray-900" href="/courses/{{ $course->id }}/edit">Edit</a>

                        <form action="/courses/{{ $course->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-3 cursor-pointer font-medium text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout = null;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '{{ csrf_token() }}';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a class="font-medium text-blue-600 hover:text-blue-800" href="/courses/${course.id}">View</a>
                        <a class="ml-3 font-medium text-gray-700 hover:text-gray-900" href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="ml-3 cursor-pointer font-medium text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            try {
                const params = new URLSearchParams({ search });
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                courseResults.innerHTML = '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';
                console.error(error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
</x-layouts.app>