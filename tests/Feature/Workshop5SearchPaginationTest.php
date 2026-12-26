<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function workshop5User(array $attributes = []): User
{
    return User::factory()->create(array_merge(['role' => 'user'], $attributes));
}

function workshop5Course(User $user, array $attributes = []): Course
{
    return $user->courses()->create(array_merge([
        'name' => 'Laravel Search',
        'description' => 'Search test course',
        'duration' => 10,
        'fee' => 250,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $attributes));
}

it('returns the student page without retrieving student records', function () {
    $user = workshop5User();
    Student::create([
        'name' => 'Initial Student',
        'email' => 'initial@example.com',
        'phone' => '07700000000',
        'address' => null,
        'date_of_birth' => null,
    ]);

    $this->actingAs($user)->get('/students')
        ->assertOk()
        ->assertSee('student-table-body')
        ->assertDontSee('Initial Student');
});

it('searches and paginates students', function () {
    $user = workshop5User();

    foreach (range(1, 12) as $number) {
        Student::create([
            'name' => "Student {$number}",
            'email' => "student{$number}@example.com",
            'phone' => "077{$number}",
            'address' => null,
            'date_of_birth' => null,
        ]);
    }

    $this->actingAs($user)->getJson('/students/data?page=1')
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(10, 'students');

    $this->actingAs($user)->getJson('/students/data?search=Student 12&page=1')
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Student 12');
});

it('searches only owned courses for regular users', function () {
    $owner = workshop5User(['email' => 'owner@example.com']);
    $other = workshop5User(['email' => 'other@example.com']);
    workshop5Course($owner, ['name' => 'Laravel Owner']);
    workshop5Course($other, ['name' => 'Laravel Other']);

    $this->actingAs($owner)->getJson('/courses/search?search=Laravel')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Owner');

    $this->actingAs($owner)->getJson('/courses/search?search=Other')
        ->assertOk()
        ->assertJsonCount(0);
});

it('allows administrators to search all courses', function () {
    $owner = workshop5User(['email' => 'owner@example.com']);
    $admin = workshop5User(['email' => 'admin@example.com', 'role' => 'admin']);
    workshop5Course($owner, ['name' => 'Laravel Admin Search']);

    $this->actingAs($admin)->getJson('/courses/search?search=Admin')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Admin Search');
});

it('requires authentication for search and data endpoints', function () {
    $this->getJson('/courses/search')->assertUnauthorized();
    $this->getJson('/students/data')->assertUnauthorized();
});
