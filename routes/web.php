<?php

use App\Http\Controllers\AuthController;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/students', function () {
        return view('student.list', ['students' => Student::all()]);
    })->name('students.index');

    Route::get('/students/create', function () {
        return view('student.create');
    });

    Route::post('/students', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student = Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    });

    Route::get('/students/{student}', function (Student $student) {
        return view('student.detail', ['student' => $student]);
    });

    Route::get('/students/{student}/edit', function (Student $student) {
        return view('student.edit', ['student' => $student]);
    });

    Route::put('/students/{student}', function (Request $request, Student $student) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student->id)],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($validated);

        return redirect('/students/'.$student->id)
            ->with('success', 'Student updated successfully!');
    });

    Route::delete('/students/{student}', function (Student $student) {
        $student->delete();

        return redirect('/students')->with('success', 'Student deleted successfully!');
    });

    $courseRules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:2000',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
    ];

    Route::get('/courses', function (Request $request) {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    })->name('courses.index');

    Route::get('/courses/create', function () {
        return view('course.create');
    });

    Route::post('/courses', function (Request $request) use ($courseRules) {
        $validated = $request->validate($courseRules);
        $validated['is_active'] = $request->boolean('is_active');

        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    });

    Route::get('/courses/{course}', function (Course $course) {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    });

    Route::get('/courses/{course}/edit', function (Course $course) {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    });

    Route::put('/courses/{course}', function (Request $request, Course $course) use ($courseRules) {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($courseRules);
        $validated['is_active'] = $request->boolean('is_active');
        $course->update($validated);

        return redirect('/courses/'.$course->id)
            ->with('success', 'Course updated successfully!');
    });

    Route::delete('/courses/{course}', function (Course $course) {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect('/courses')->with('success', 'Course deleted successfully!');
    });
});
