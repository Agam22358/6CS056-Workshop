<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function createWorkshopUser(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'role' => 'user',
    ], $attributes));
}

function createWorkshopCourse(User $user, array $attributes = []): Course
{
    return $user->courses()->create(array_merge([
        'name' => 'Laravel Workshop',
        'description' => 'Authentication course',
        'duration' => 10,
        'fee' => 199.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $attributes));
}

it('registers a user and assigns the user role', function () {
    $this->post('/register', [
        'name' => 'New Staff',
        'email' => 'staff@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
    ])
        ->assertRedirect('/courses');

    $user = User::where('email', 'staff@example.com')->firstOrFail();

    expect($user->role)->toBe('user');
    expect(Hash::check('Password123!', $user->password))->toBeTrue();
});

it('rejects invalid registration data', function () {
    createWorkshopUser(['email' => 'existing@example.com']);

    $this->post('/register', [
        'name' => '',
        'email' => 'invalid-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])
        ->assertSessionHasErrors(['name', 'email', 'password']);
});

it('rejects duplicate registration email addresses', function () {
    createWorkshopUser(['email' => 'existing@example.com']);

    $this->post('/register', [
        'name' => 'Duplicate User',
        'email' => 'existing@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])
        ->assertSessionHasErrors('email');
});

it('logs in valid credentials and regenerates the session', function () {
    $user = createWorkshopUser([
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);

    $this->withSession(['login_marker' => 'before'])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ])
        ->assertRedirect('/courses');

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid login credentials', function () {
    createWorkshopUser([
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);

    $this->post('/login', [
        'email' => 'login@example.com',
        'password' => 'WrongPassword!',
    ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('protects course and student routes', function () {
    $this->get('/courses')->assertRedirect('/login');
    $this->get('/courses/create')->assertRedirect('/login');
    $this->get('/students')->assertRedirect('/login');
    $this->get('/students/create')->assertRedirect('/login');
});

it('logs out and invalidates the session', function () {
    $user = createWorkshopUser();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
    $this->get('/courses')->assertRedirect('/login');
});

it('isolates owners from other users courses', function () {
    $owner = createWorkshopUser(['email' => 'owner@example.com']);
    $other = createWorkshopUser(['email' => 'other@example.com']);
    $course = createWorkshopCourse($owner);

    $this->actingAs($other)->get("/courses/{$course->id}")
        ->assertForbidden();

    $this->actingAs($other)->get("/courses/{$course->id}/edit")
        ->assertForbidden();

    $this->actingAs($other)->put("/courses/{$course->id}", [
        'name' => 'Unauthorized',
        'description' => 'Unauthorized',
        'duration' => 10,
        'fee' => 100,
        'difficulty' => 'Hard',
        'is_active' => true,
    ])->assertForbidden();

    $this->actingAs($other)->delete("/courses/{$course->id}")
        ->assertForbidden();
});

it('allows an administrator to manage every course', function () {
    $owner = createWorkshopUser(['email' => 'owner@example.com']);
    $admin = createWorkshopUser([
        'email' => 'admin@example.com',
        'role' => 'admin',
    ]);
    $course = createWorkshopCourse($owner);

    $this->actingAs($admin)->get("/courses/{$course->id}")
        ->assertOk();

    $this->actingAs($admin)->get('/courses')
        ->assertOk()
        ->assertSee('Laravel Workshop');
});

it('saves the authenticated user as the course owner', function () {
    $user = createWorkshopUser();

    $this->actingAs($user)->post('/courses', [
        'name' => 'Owned Course',
        'description' => 'Owner test',
        'duration' => 8,
        'fee' => 150,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->assertDatabaseHas('courses', [
        'name' => 'Owned Course',
        'user_id' => $user->id,
    ]);
});

it('shows only owned courses to regular users', function () {
    $owner = createWorkshopUser(['email' => 'owner@example.com']);
    $other = createWorkshopUser(['email' => 'other@example.com']);
    createWorkshopCourse($owner, ['name' => 'Owner Course']);
    createWorkshopCourse($other, ['name' => 'Other Course']);

    $this->actingAs($owner)->get('/courses')
        ->assertOk()
        ->assertSee('Owner Course')
        ->assertDontSee('Other Course');
});

it('keeps students shared and accessible to registered users', function () {
    $user = createWorkshopUser();

    $this->actingAs($user)->get('/students')
        ->assertOk();
});
