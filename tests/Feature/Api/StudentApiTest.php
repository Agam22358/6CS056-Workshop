<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a student and returns 201 JSON', function () {
    $response = $this->postJson('/api/students', [
        'name' => 'Alex Morgan',
        'email' => 'alex@example.com',
        'phone' => '07700000000',
        'address' => 'London',
        'date_of_birth' => '2000-05-10',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'Alex Morgan')
        ->assertJsonPath('data.email', 'alex@example.com');

    $this->assertDatabaseHas('students', [
        'email' => 'alex@example.com',
    ]);
});

it('lists and shows students', function () {
    $student = Student::create([
        'name' => 'Sam Taylor',
        'email' => 'sam@example.com',
        'phone' => '07711111111',
        'address' => 'Manchester',
        'date_of_birth' => '1998-03-20',
    ]);

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonPath('data.0.email', 'sam@example.com');

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.name', 'Sam Taylor');
});

it('updates and deletes a student', function () {
    $student = Student::create([
        'name' => 'Taylor West',
        'email' => 'taylor@example.com',
        'phone' => '07722222222',
        'address' => null,
        'date_of_birth' => null,
    ]);

    $this->patchJson("/api/students/{$student->id}", [
        'name' => 'Taylor Updated',
        'email' => 'taylor@example.com',
        'phone' => '07733333333',
        'address' => 'Birmingham',
        'date_of_birth' => '1995-08-12',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Taylor Updated');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Taylor Updated',
    ]);

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertModelMissing($student);
});

it('returns 422 when required student data is invalid', function () {
    $this->postJson('/api/students', [
        'name' => '',
        'email' => 'not-an-email',
        'phone' => '',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});
