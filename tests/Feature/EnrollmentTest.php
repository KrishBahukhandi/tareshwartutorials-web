<?php

use App\Models\Batch;
use App\Models\Enrollment;
use App\Models\User;

function student(array $attributes = []): User
{
    return User::factory()->create([
        'role' => 'student',
        'is_active' => true,
        ...$attributes,
    ]);
}

function teacher(array $attributes = []): User
{
    return User::factory()->create([
        'role' => 'teacher',
        'is_active' => true,
        ...$attributes,
    ]);
}

test('retired enrollment cannot add a student to an active batch', function () {
    $student = student();
    $batch = Batch::factory()->create(['student_limit' => 2]);

    $response = $this->actingAs($student)
        ->post("/student/batches/{$batch->id}/enroll");

    $response->assertNotFound();
    $this->assertDatabaseMissing('enrollments', [
        'student_id' => $student->id,
        'batch_id' => $batch->id,
        'status' => 'active',
        'progress_percentage' => 0,
    ]);
});

test('student cannot enroll if batch is full', function () {
    $student = student();
    $batch = Batch::factory()->create(['student_limit' => 1]);
    Enrollment::factory()->create(['batch_id' => $batch->id]);

    $response = $this->actingAs($student)
        ->post("/student/batches/{$batch->id}/enroll");

    $response->assertNotFound();
    expect($batch->fresh()->enrollmentCount())->toBe(1);
});

test('student cannot enroll twice in same batch', function () {
    $student = student();
    $batch = Batch::factory()->create();
    Enrollment::factory()->create([
        'student_id' => $student->id,
        'batch_id' => $batch->id,
    ]);

    $response = $this->actingAs($student)
        ->post("/student/batches/{$batch->id}/enroll");

    $response->assertNotFound();
    expect(Enrollment::where('student_id', $student->id)->where('batch_id', $batch->id)->count())->toBe(1);
});

test('student cannot enroll in inactive batch', function () {
    $student = student();
    $batch = Batch::factory()->inactive()->create();

    $response = $this->actingAs($student)
        ->post("/student/batches/{$batch->id}/enroll");

    $response->assertNotFound();
    expect(Enrollment::count())->toBe(0);
});

test('retired withdrawal cannot change active enrollment', function () {
    $student = student();
    $batch = Batch::factory()->create();
    $enrollment = Enrollment::factory()->create([
        'student_id' => $student->id,
        'batch_id' => $batch->id,
    ]);

    $response = $this->actingAs($student)
        ->delete("/student/batches/{$batch->id}/enroll");

    $response->assertNotFound();
    expect($enrollment->fresh()->status)->toBe('active');
});

test('dropped enrollment is not counted as active', function () {
    $batch = Batch::factory()->create(['student_limit' => 1]);
    Enrollment::factory()->dropped()->create(['batch_id' => $batch->id]);

    expect($batch->fresh()->enrollmentCount())->toBe(0)
        ->and($batch->fresh()->isFull())->toBeFalse();
});

test('unauthenticated users cannot enroll', function () {
    $batch = Batch::factory()->create();

    $response = $this->post("/student/batches/{$batch->id}/enroll");

    $response->assertNotFound();
});

test('teachers cannot access retired enrollment routes', function () {
    $teacher = teacher();
    $batch = Batch::factory()->create();

    $response = $this->actingAs($teacher)
        ->post("/student/batches/{$batch->id}/enroll");

    $response->assertNotFound();
});
