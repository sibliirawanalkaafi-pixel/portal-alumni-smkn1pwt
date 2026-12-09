<?php

use App\Enums\LifecycleStatus;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('student can login using 10-digit NISN and access portal', function () {
    $major = Major::factory()->create(['code' => 'RPL', 'slug' => 'rpl']);
    $user = User::factory()->student('0081234569')->create([
        'email' => null,
        'password' => Hash::make('secret123'),
    ]);
    StudentProfile::factory()->create([
        'user_id' => $user->id,
        'major_id' => $major->id,
        'lifecycle_status' => LifecycleStatus::Active,
    ]);

    $response = $this->post('/login', [
        'identifier' => '0081234569',
        'password' => 'secret123',
    ]);

    $response->assertRedirect('/portal');
    $this->assertAuthenticatedAs($user);

    $portalResponse = $this->get('/portal');
    $portalResponse->assertOk();
    $portalResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    expect($portalResponse->headers->get('Cache-Control'))->toContain('no-store');
});

test('admin and teacher can login using email and RBAC blocks cross-role access', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'admin@smkn1.sch.id',
        'password' => Hash::make('secret123'),
    ]);
    $teacher = User::factory()->teacher()->create([
        'email' => 'guru@smkn1.sch.id',
        'password' => Hash::make('secret123'),
    ]);
    $student = User::factory()->student('0081112223')->create([
        'password' => Hash::make('secret123'),
    ]);
    StudentProfile::factory()->create(['user_id' => $student->id]);

    $this->post('/login', [
        'identifier' => 'admin@smkn1.sch.id',
        'password' => 'secret123',
    ])->assertRedirect('/admin');

    $this->actingAs($student)->get('/admin')->assertForbidden();
    $this->actingAs($student)->get('/teacher')->assertForbidden();
    $this->actingAs($teacher)->get('/admin')->assertForbidden();
    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($teacher)->get('/teacher')->assertOk();
});

test('inactive user cannot login', function () {
    User::factory()->student('0089990001')->create([
        'is_active' => false,
        'password' => Hash::make('secret123'),
    ]);

    $response = $this->post('/login', [
        'identifier' => '0089990001',
        'password' => 'secret123',
    ]);

    $response->assertSessionHasErrors('identifier');
    $this->assertGuest();
});

test('graduated alumni without personal_email_bound_at is forced to bind personal email', function () {
    $major = Major::factory()->create();
    $alumni = User::factory()->student('0075556667')->create([
        'email' => 'siswa007@smkn1.sch.id',
        'password' => Hash::make('secret123'),
    ]);
    $profile = StudentProfile::factory()->create([
        'user_id' => $alumni->id,
        'major_id' => $major->id,
        'current_grade' => 'ALUMNI',
        'lifecycle_status' => LifecycleStatus::Graduated,
        'personal_email_bound_at' => null,
    ]);

    $this->actingAs($alumni)
        ->get('/portal')
        ->assertRedirect('/portal/bind-email');

    // Reject school domain email
    $this->actingAs($alumni)
        ->post('/portal/bind-email', ['personal_email' => 'alumni@smkn1.sch.id'])
        ->assertSessionHasErrors('personal_email');

    // Accept valid personal email
    $this->actingAs($alumni)
        ->post('/portal/bind-email', ['personal_email' => 'alumni.pribadi@gmail.com'])
        ->assertRedirect('/portal');

    $alumni->refresh();
    $profile->refresh();

    expect($alumni->email)->toBe('alumni.pribadi@gmail.com')
        ->and($profile->personal_email_bound_at)->not->toBeNull();

    $this->actingAs($alumni)->get('/portal')->assertOk();
});
