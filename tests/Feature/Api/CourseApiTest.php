<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a course and returns 201 JSON', function () {
    $response = $this->postJson('/api/courses', [
        'name' => 'Laravel Fundamentals',
        'description' => 'Build REST APIs with Laravel',
        'duration' => 12,
        'fee' => 249.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'Laravel Fundamentals')
        ->assertJsonPath('data.difficulty', 'Medium');

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Fundamentals',
    ]);
});

it('lists and shows courses', function () {
    $course = Course::create([
        'name' => 'PHP Basics',
        'description' => 'Learn PHP fundamentals',
        'duration' => 8,
        'fee' => 199.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'PHP Basics');

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.name', 'PHP Basics');
});

it('updates and deletes a course', function () {
    $course = Course::create([
        'name' => 'Advanced PHP',
        'description' => 'Advanced PHP programming',
        'duration' => 10,
        'fee' => 299.00,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $this->patchJson("/api/courses/{$course->id}", [
        'name' => 'Advanced Laravel',
        'description' => 'Advanced Laravel programming',
        'duration' => 14,
        'fee' => 349.00,
        'difficulty' => 'Hard',
        'is_active' => true,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Advanced Laravel');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Laravel',
    ]);

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertModelMissing($course);
});

it('returns 422 when course data is invalid', function () {
    $this->postJson('/api/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -1,
        'difficulty' => 'Impossible',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
});
